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
                    <p class="mt-2 text-sm leading-6 text-slate-600">The PDF is queued. Start the Laravel queue worker if this status does not change.</p>
                @elseif ($contentImport->status === 'processing')
                    <h3 class="text-lg font-semibold text-slate-900">Categorizing the book</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">The engine reads the PDF in page batches and combines them into a consistent course structure. A long book can take several minutes.</p>
                @else
                    <h3 class="text-lg font-semibold text-rose-800">Import could not be completed</h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-rose-700">{{ $contentImport->error ?: 'The import failed. Check the application log for details.' }}</p>
                @endif
                <div class="mt-5">
                    <a href="{{ route('content-imports.pdf.create') }}" class="btn-secondary">Back to PDF Content Engine</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
