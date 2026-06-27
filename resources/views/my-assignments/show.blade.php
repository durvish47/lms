<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $assignment->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $assignment->topic?->title ?? '-' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('my-assignments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
                @if(! $submission || in_array($submission->status, ['draft', 'submitted', 'revision_requested']))
                    <a href="{{ route('my-assignments.create', $assignment) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">{{ $submission ? 'Resubmit' : 'Submit' }}</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div><dt class="text-sm font-medium text-slate-500">Trainer</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $assignment->creator?->name ?? 'System' }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Due Date</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ optional($assignment->due_date)->format('d M Y, h:i A') ?? 'No due date' }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Maximum Marks</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ number_format($assignment->max_marks, 2) }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Status</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst($submission?->status ?? 'pending') }}</dd></div>
                </dl>
                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $assignment->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Submission</h3>
                @if($submission)
                    <div class="mt-4 space-y-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $submission->submission_text ?: 'No submission text provided.' }}</div>
                        <div class="grid gap-3 md:grid-cols-2">
                            @foreach($submission->attachments as $attachment)
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <div class="font-semibold text-slate-900">{{ $attachment->original_name }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ strtoupper(pathinfo($attachment->original_name, PATHINFO_EXTENSION)) }} · {{ number_format($attachment->size / 1024, 1) }} KB</div>
                                    <a href="{{ route('assignments.submissions.attachments.download', [$assignment, $submission, $attachment]) }}" class="mt-3 inline-flex rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Download</a>
                                </div>
                            @endforeach
                        </div>

                        @if($submission->status === 'reviewed' || $submission->status === 'revision_requested')
                            <div class="grid gap-4 md:grid-cols-3">
                                <div class="dashboard-card"><div class="text-sm text-slate-500">Score</div><div class="mt-2 text-3xl font-bold">{{ $submission->score !== null ? number_format($submission->score, 2) : '—' }}</div></div>
                                <div class="dashboard-card"><div class="text-sm text-slate-500">Pass / Fail</div><div class="mt-2 text-3xl font-bold {{ $submission->is_passed ? 'text-emerald-600' : 'text-red-600' }}">{{ $submission->is_passed ? 'PASS' : 'FAIL' }}</div></div>
                                <div class="dashboard-card"><div class="text-sm text-slate-500">Reviewed</div><div class="mt-2 text-xl font-semibold">{{ optional($submission->reviewed_at)->format('d M Y, h:i A') ?? '—' }}</div></div>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $submission->feedback ?: 'No feedback provided.' }}</div>
                        @else
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">This submission is awaiting review.</div>
                        @endif
                    </div>
                @else
                    <div class="mt-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">No submission yet. Use the submit button to start.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
