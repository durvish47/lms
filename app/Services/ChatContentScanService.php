<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ChatContentScanService
{
    public function scan(?string $body = null, ?UploadedFile $attachment = null): array
    {
        $textIssues = [];
        $attachmentIssues = [];

        if (filled($body)) {
            $textIssues = $this->scanText($body);
        }

        if ($attachment) {
            $attachmentIssues = $this->scanAttachment($attachment);
        }

        $issues = array_values(array_unique(array_merge($textIssues, $attachmentIssues)));

        return [
            'allowed' => empty($issues),
            'issues' => $issues,
            'text_issues' => $textIssues,
            'attachment_issues' => $attachmentIssues,
        ];
    }

    private function scanText(string $body): array
    {
        $text = Str::lower($body);
        $issues = [];

        foreach ([
            '<script' => 'Text contains HTML script markup.',
            'javascript:' => 'Text contains a javascript URI pattern.',
            'data:text/html' => 'Text contains an embedded HTML data URI.',
            '<?php' => 'Text contains PHP code markup.',
            'eval(' => 'Text contains a code execution pattern.',
            'base64_decode(' => 'Text contains a code execution pattern.',
        ] as $needle => $message) {
            if (str_contains($text, $needle)) {
                $issues[] = $message;
            }
        }

        return $issues;
    }

    private function scanAttachment(UploadedFile $attachment): array
    {
        $mimeType = $attachment->getMimeType() ?: '';
        $extension = Str::lower($attachment->getClientOriginalExtension());
        $contents = @file_get_contents($attachment->getRealPath()) ?: '';
        $issues = [];

        if ($mimeType === 'application/pdf' || $extension === 'pdf') {
            $issues = array_merge($issues, $this->scanPdf($contents));
        } elseif (str_starts_with($mimeType, 'image/')) {
            $issues = array_merge($issues, $this->scanImage($attachment, $contents));
        } else {
            $issues[] = 'Only PDF and image attachments are allowed.';
        }

        return $issues;
    }

    private function scanPdf(string $contents): array
    {
        $issues = [];
        $haystack = Str::lower($contents);

        if (! str_starts_with($contents, '%PDF')) {
            $issues[] = 'The uploaded PDF appears to be invalid.';
        }

        foreach ([
            '/js',
            '/javascript',
            '/launch',
            '/openaction',
            '/aa',
            '/richmedia',
            '/embeddedfile',
            '/xfa',
            '/submitform',
        ] as $needle) {
            if (str_contains($haystack, $needle)) {
                $issues[] = 'The PDF contains active content or embedded action markers.';
                break;
            }
        }

        return $issues;
    }

    private function scanImage(UploadedFile $attachment, string $contents): array
    {
        $issues = [];

        if (! @getimagesize($attachment->getRealPath())) {
            $issues[] = 'The uploaded image appears to be invalid.';
        }

        if (str_contains(Str::lower($contents), '<script') || str_contains(Str::lower($contents), '<?php')) {
            $issues[] = 'The image contains suspicious embedded markup.';
        }

        return $issues;
    }
}
