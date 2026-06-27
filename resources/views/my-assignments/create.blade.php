<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">{{ $submission ? 'Resubmit Assignment' : 'Submit Assignment' }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $assignment->title }}</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-6">
            @if($submission)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm text-slate-500">Current Status</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</div>
                    @if($submission->feedback)
                        <p class="mt-4 text-sm text-slate-600 whitespace-pre-line">{{ $submission->feedback }}</p>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('my-assignments.store', $assignment) }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Submission Text</label>
                    <textarea name="submission_text" rows="10" class="mt-1 w-full rounded-xl border-slate-300" placeholder="Write your response here...">{{ old('submission_text', $submission?->submission_text) }}</textarea>
                    @error('submission_text')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-slate-700">Attachments</label>
                    <input type="file" name="attachments[]" multiple class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp">
                    <p class="mt-2 text-xs text-slate-500">Allowed: PDF, DOC, DOCX, JPG, JPEG, PNG, WEBP. Multiple files are supported.</p>
                    @error('attachments')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    @error('attachments.*')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('my-assignments.show', $assignment) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">{{ $submission ? 'Resubmit' : 'Submit Assignment' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
