<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use ZipArchive;
use DOMDocument;
use DOMElement;
use DOMXPath;

class ModuleMediaController extends Controller
{
    public function storeDocument(Request $request): JsonResponse
    {
        $request->validate([
            'document' => [
                'required',
                'file',
                'max:10240',
                'mimetypes:application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip',
            ],
        ]);

        $document = $request->file('document');

        if (strtolower((string) $document->getClientOriginalExtension()) !== 'docx') {
            throw ValidationException::withMessages([
                'document' => 'Please upload a .docx Word document.',
            ]);
        }

        $tempPath = $document->store('module-content/temp-documents', 'local');
        $html = '';

        try {
            $html = $this->convertDocxToHtml(Storage::disk('local')->path($tempPath));
        } finally {
            Storage::disk('local')->delete($tempPath);
        }

        return response()->json([
            'html' => $html,
        ]);
    }

    private function convertDocxToHtml(string $path): string
    {
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'document' => 'Unable to read the Word document.',
            ]);
        }

        $documentXml = $zip->getFromName('word/document.xml');

        if ($documentXml === false) {
            $zip->close();

            throw ValidationException::withMessages([
                'document' => 'The Word document is missing content.',
            ]);
        }

        $relationships = $this->readDocxRelationships($zip->getFromName('word/_rels/document.xml.rels') ?: '');
        $mediaDirectory = 'module-content/imported-docx/' . Str::uuid()->toString();

        $dom = new DOMDocument();
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = false;
        $dom->loadXML($documentXml, LIBXML_NOERROR | LIBXML_NOWARNING);

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

        $body = $xpath->query('//w:body')->item(0);

        if (! $body instanceof DOMElement) {
            $zip->close();

            return '';
        }

        $html = [];
        $openListType = null;

        foreach ($body->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            if ($child->localName === 'sectPr') {
                continue;
            }

            if ($child->localName === 'p') {
                $paragraph = $this->renderDocxParagraph($child, $xpath, $relationships, $zip, $mediaDirectory);

                if ($paragraph === '') {
                    continue;
                }

                $listType = $this->detectDocxListType($child, $xpath);

                if ($listType) {
                    if ($openListType !== $listType) {
                        if ($openListType) {
                            $html[] = '</' . $openListType . '>';
                        }

                        $html[] = '<' . $listType . '>';
                        $openListType = $listType;
                    }

                    $html[] = '<li>' . $paragraph . '</li>';
                    continue;
                }

                if ($openListType) {
                    $html[] = '</' . $openListType . '>';
                    $openListType = null;
                }

                $tag = $this->detectDocxParagraphTag($child, $xpath);
                $html[] = '<' . $tag . '>' . $paragraph . '</' . $tag . '>';
                continue;
            }

            if ($openListType) {
                $html[] = '</' . $openListType . '>';
                $openListType = null;
            }

            if ($child->localName === 'tbl') {
                $table = $this->renderDocxTable($child, $xpath, $relationships, $zip, $mediaDirectory);

                if ($table !== '') {
                    $html[] = $table;
                }
            }
        }

        if ($openListType) {
            $html[] = '</' . $openListType . '>';
        }

        $zip->close();

        return implode('', $html);
    }

    private function readDocxRelationships(string $xml): array
    {
        if (trim($xml) === '') {
            return [];
        }

        $dom = new DOMDocument();
        $dom->loadXML($xml, LIBXML_NOERROR | LIBXML_NOWARNING);

        $relationships = [];

        foreach ($dom->getElementsByTagName('Relationship') as $relationship) {
            if (! $relationship instanceof DOMElement) {
                continue;
            }

            $relationships[$relationship->getAttribute('Id')] = $relationship->getAttribute('Target');
        }

        return $relationships;
    }

    private function detectDocxParagraphTag(DOMElement $paragraph, DOMXPath $xpath): string
    {
        $style = trim((string) $xpath->evaluate('string(w:pPr/w:pStyle/@w:val)', $paragraph));

        return match (true) {
            str_contains($style, 'Heading1') => 'h1',
            str_contains($style, 'Heading2') => 'h2',
            str_contains($style, 'Heading3') => 'h3',
            default => 'p',
        };
    }

    private function detectDocxListType(DOMElement $paragraph, DOMXPath $xpath): ?string
    {
        $style = trim((string) $xpath->evaluate('string(w:pPr/w:pStyle/@w:val)', $paragraph));

        if ($style === '') {
            return null;
        }

        if (preg_match('/bullet/i', $style)) {
            return 'ul';
        }

        if (preg_match('/number/i', $style)) {
            return 'ol';
        }

        return null;
    }

    private function renderDocxParagraph(DOMElement $paragraph, DOMXPath $xpath, array $relationships, ZipArchive $zip, string $mediaDirectory): string
    {
        $content = $this->renderDocxInlineNodes($paragraph, $xpath, $relationships, $zip, $mediaDirectory);

        return trim($content);
    }

    private function renderDocxInlineNodes(DOMElement $node, DOMXPath $xpath, array $relationships, ZipArchive $zip, string $mediaDirectory): string
    {
        $html = '';

        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === 'r') {
                $html .= $this->renderDocxRun($child, $xpath, $relationships, $zip, $mediaDirectory);
                continue;
            }

            if ($child instanceof DOMElement && $child->localName === 'hyperlink') {
                $relId = $child->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id');
                $href = $relationships[$relId] ?? '';
                $inner = $this->renderDocxInlineNodes($child, $xpath, $relationships, $zip, $mediaDirectory);

                if ($href !== '') {
                    $html .= '<a href="' . e($href) . '" target="_blank" rel="noopener noreferrer">' . $inner . '</a>';
                } else {
                    $html .= $inner;
                }
                continue;
            }

            if ($child instanceof DOMElement && in_array($child->localName, ['br', 'cr'], true)) {
                $html .= '<br>';
            }
        }

        return $html;
    }

    private function renderDocxRun(DOMElement $run, DOMXPath $xpath, array $relationships, ZipArchive $zip, string $mediaDirectory): string
    {
        $text = '';
        $images = [];

        foreach ($run->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === 't') {
                $text .= e($child->textContent);
                continue;
            }

            if ($child instanceof DOMElement && $child->localName === 'tab') {
                $text .= '&nbsp;&nbsp;&nbsp;&nbsp;';
                continue;
            }

            if ($child instanceof DOMElement && $child->localName === 'drawing') {
                $blips = $xpath->query('.//a:blip', $child);

                foreach ($blips as $blip) {
                    if (! $blip instanceof DOMElement) {
                        continue;
                    }

                    $embed = $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed');
                    $target = $relationships[$embed] ?? null;

                    if (! $target) {
                        continue;
                    }

                    $images[] = $this->extractDocxImage($zip, $target, $mediaDirectory);
                }
            }
        }

        $formatted = $text;
        $runProperties = $run->getElementsByTagName('rPr')->item(0);

        if ($runProperties instanceof DOMElement) {
            $hasBold = $runProperties->getElementsByTagName('b')->length > 0;
            $hasItalic = $runProperties->getElementsByTagName('i')->length > 0;
            $hasUnderline = $runProperties->getElementsByTagName('u')->length > 0;
            $hasStrike = $runProperties->getElementsByTagName('strike')->length > 0;

            if ($hasStrike) {
                $formatted = '<s>' . $formatted . '</s>';
            }

            if ($hasUnderline) {
                $formatted = '<u>' . $formatted . '</u>';
            }

            if ($hasItalic) {
                $formatted = '<em>' . $formatted . '</em>';
            }

            if ($hasBold) {
                $formatted = '<strong>' . $formatted . '</strong>';
            }
        }

        $formatted .= implode('', $images);

        return $formatted;
    }

    private function renderDocxTable(DOMElement $table, DOMXPath $xpath, array $relationships, ZipArchive $zip, string $mediaDirectory): string
    {
        $rows = [];

        foreach ($table->childNodes as $row) {
            if (! $row instanceof DOMElement || $row->localName !== 'tr') {
                continue;
            }

            $cells = [];

            foreach ($row->childNodes as $cell) {
                if (! $cell instanceof DOMElement || $cell->localName !== 'tc') {
                    continue;
                }

                $cells[] = trim($this->renderDocxInlineNodes($cell, $xpath, $relationships, $zip, $mediaDirectory));
            }

            $rows[] = $cells;
        }

        if (! $rows) {
            return '';
        }

        $html = '<table><tbody>';

        foreach ($rows as $cells) {
            $html .= '<tr>';

            foreach ($cells as $cell) {
                $html .= '<td>' . ($cell !== '' ? $cell : '&nbsp;') . '</td>';
            }

            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    private function extractDocxImage(ZipArchive $zip, string $target, string $mediaDirectory): string
    {
        $normalizedTarget = ltrim(str_replace('\\', '/', $target), '/');
        $contents = $zip->getFromName('word/' . $normalizedTarget);

        if ($contents === false) {
            return '';
        }

        $extension = pathinfo($normalizedTarget, PATHINFO_EXTENSION) ?: 'png';
        $filename = Str::uuid()->toString() . '.' . $extension;
        $path = $mediaDirectory . '/' . $filename;

        Storage::disk('public')->put($path, $contents);

        return '<img src="' . e(Storage::disk('public')->url($path)) . '" alt="Imported image">';
    }
}
