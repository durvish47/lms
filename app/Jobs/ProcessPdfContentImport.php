<?php

namespace App\Jobs;

use App\Models\ContentImport;
use App\Services\PdfContentIngestionEngine;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProcessPdfContentImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 3600;
    public int $tries = 1;

    public function __construct(public int $contentImportId) {}

    public function handle(PdfContentIngestionEngine $engine): void
    {
        $import = ContentImport::with('user')->find($this->contentImportId);
        if (! $import || $import->status !== 'queued') return;

        $import->update([
            'status' => 'processing',
            'progress_percentage' => 2,
            'progress_message' => 'Preparing the PDF for extraction',
        ]);

        try {
            $result = $engine->import(
                Storage::disk('local')->path($import->stored_path),
                $import->user,
                fn (int $percentage, string $message) => $import->update([
                    'progress_percentage' => min(99, max(2, $percentage)),
                    'progress_message' => $message,
                ])
            );
            $import->update([
                'status' => 'completed',
                'progress_percentage' => 100,
                'progress_message' => 'Import complete',
                'topic_id' => $result['topic']->id,
                'counts' => $result['counts'],
            ]);
        } catch (Throwable $exception) {
            report($exception);
            $import->update([
                'status' => 'failed',
                'error' => $exception instanceof ValidationException
                    ? collect($exception->errors())->flatten()->first()
                    : 'The PDF import failed. Check the application log or try again.',
            ]);
        } finally {
            Storage::disk('local')->delete($import->stored_path);
        }
    }

    public function failed(Throwable $exception): void
    {
        ContentImport::query()->whereKey($this->contentImportId)->whereIn('status', ['queued', 'processing'])->update([
            'status' => 'failed',
            'error' => 'The background worker stopped during import. Check the application log or try again.',
        ]);
    }
}
