<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPdfContentImport;
use App\Models\ContentImport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PdfContentImportController extends Controller
{
    public function create(): View
    {
        return view('content-imports.pdf');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);
        $path = $validated['pdf']->store('content-imports/temp', 'local');

        $import = ContentImport::create([
            'user_id' => $request->user()->id,
            'stored_path' => $path,
            'original_name' => $validated['pdf']->getClientOriginalName(),
            'status' => 'queued',
        ]);
        ProcessPdfContentImport::dispatch($import->id);

        return redirect()->route('content-imports.show', $import);
    }

    public function show(Request $request, ContentImport $contentImport): View|RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin() || $contentImport->user_id === $request->user()->id, 403);
        $contentImport->load('topic');

        if ($contentImport->status === 'completed' && $contentImport->topic) {
            $summary = collect($contentImport->counts ?? [])->map(fn ($count, $type) => $count.' '.$type)->implode(', ');
            return redirect()->route('topics.show', $contentImport->topic)
                ->with('success', 'PDF categorized and saved as draft content: '.$summary.'. Review it before publishing.');
        }

        return view('content-imports.status', compact('contentImport'));
    }
}
