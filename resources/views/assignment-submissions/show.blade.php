<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Review Submission</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $assignment->title }} · {{ $submission->learner?->name }}</p>
            </div>
            <a href="{{ route('assignments.show', $assignment) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back to Assignment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div><dt class="text-sm font-medium text-slate-500">Learner</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $submission->learner?->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Submitted</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ optional($submission->submitted_at)->format('d M Y, h:i A') ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Current Status</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Maximum Marks</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ number_format($assignment->max_marks, 2) }}</dd></div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Submission Content</h3>
                <p class="mt-4 whitespace-pre-line rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">{{ $submission->submission_text ?: 'No submission text provided.' }}</p>

                <div class="mt-6 grid gap-3 md:grid-cols-2">
                    @forelse($submission->attachments as $attachment)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="font-semibold text-slate-900">{{ $attachment->original_name }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ $attachment->mime_type ?? 'File' }} · {{ number_format($attachment->size / 1024, 1) }} KB</div>
                            @if(str_starts_with($attachment->mime_type ?? '', 'image/'))
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->path) }}" alt="{{ $attachment->original_name }}" class="mt-3 max-h-48 rounded-xl border border-slate-200 object-cover">
                            @endif
                            <a href="{{ route('assignments.submissions.attachments.download', [$assignment, $submission, $attachment]) }}" class="mt-3 inline-flex rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Download</a>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No attachments uploaded.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('assignments.submissions.update', [$assignment, $submission]) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    <div class="grid gap-4 md:grid-cols-3">
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4"><input type="radio" name="review_outcome" value="pass" class="text-indigo-600" @checked(old('review_outcome') === 'pass')><span class="text-sm font-medium text-slate-700">Pass</span></label>
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4"><input type="radio" name="review_outcome" value="fail" class="text-indigo-600" @checked(old('review_outcome') === 'fail')><span class="text-sm font-medium text-slate-700">Fail</span></label>
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4"><input type="radio" name="review_outcome" value="revision" class="text-indigo-600" @checked(old('review_outcome') === 'revision')><span class="text-sm font-medium text-slate-700">Return for revision</span></label>
                    </div>
                    @error('review_outcome')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Score</label>
                        <input type="number" step="0.01" min="0" max="{{ $assignment->max_marks }}" name="score" value="{{ old('score', $submission->score) }}" class="mt-1 w-full rounded-xl border-slate-300">
                        @error('score')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Feedback</label>
                        <textarea name="feedback" rows="6" class="mt-1 w-full rounded-xl border-slate-300">{{ old('feedback', $submission->feedback) }}</textarea>
                        @error('feedback')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('assignments.show', $assignment) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Save Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
