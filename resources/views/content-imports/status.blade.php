<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">PDF Import Status</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $contentImport->original_name }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8"
             @if (in_array($contentImport->status, ['queued', 'processing'], true)) x-data x-init="setTimeout(() => window.location.reload(), 8000)" @endif>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @if ($contentImport->status === 'queued')
                    <h3 class="text-lg font-semibold text-slate-900">Waiting for the content worker</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">The PDF is queued and has not started yet. Start the Laravel queue worker to begin the import.</p>
                    <pre class="mt-4 overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-white">php artisan queue:work --tries=1 --timeout=0</pre>
                @elseif ($contentImport->status === 'processing')
                    <h3 class="text-lg font-semibold text-slate-900">Categorizing the book</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $contentImport->progress_message ?: 'Processing the PDF in page batches.' }}</p>
                @else
                    <h3 class="text-lg font-semibold text-rose-800">Import could not be completed</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-rose-700">{{ $contentImport->error ?: 'The import failed. Check the application log for details.' }}</p>
                @endif

                @if (in_array($contentImport->status, ['queued', 'processing'], true))
                    <div class="mt-5" role="group" aria-label="PDF import progress">
                        <div class="mb-2 flex items-center justify-between text-sm font-medium text-slate-700">
                            <span>{{ $contentImport->status === 'queued' ? 'Queued' : 'Progress' }}</span>
                            <span>{{ $contentImport->progress_percentage }}%</span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-label="Import progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $contentImport->progress_percentage }}">
                            <div class="h-full rounded-full bg-indigo-600 transition-all duration-500" style="width: {{ $contentImport->progress_percentage }}%"></div>
                        </div>
                        @if ($contentImport->status === 'processing')
                            <p class="mt-2 text-xs text-slate-500">The section counter advances after each model response. Processing time depends on the Ollama model and machine speed.</p>
                        @endif
                    </div>
                @endif
                <div class="mt-5">
                    <a href="{{ route('content-imports.pdf.create') }}" class="btn-secondary">Back to PDF Content Engine</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
