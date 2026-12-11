<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">PDF Content Engine</h2>
            <p class="mt-1 text-sm text-slate-500">Turn a source PDF into reusable LMS topics, lessons, quizzes, questions, and skills.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('content-imports.pdf.store') }}" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label for="pdf" class="block text-sm font-semibold text-slate-800">Source PDF</label>
                    <input id="pdf" name="pdf" type="file" accept=".pdf,application/pdf" required class="mt-2 block w-full rounded-xl border border-slate-300 p-3">
                    <p class="mt-2 text-xs leading-5 text-slate-500">Use a text based PDF up to 20 MB. The engine keeps Tamil in Unicode, organizes chapters, and splits long sections into shorter lessons. Legacy Bamini-font PDFs need Python with PyMuPDF installed on the server.</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                    It can create a topic with ordered chapters and lesson modules, chapter knowledge checks with reusable MCQ questions, and skill tags. Review the generated records before publishing. This does not invent questions when the source does not support them.
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('modules.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Categorize PDF and Save Drafts</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
