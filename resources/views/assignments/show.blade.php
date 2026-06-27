<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $assignment->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $assignment->topic?->title ?? '-' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('assignments.edit', $assignment) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('assignments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="dashboard-card"><div class="text-sm text-slate-500">Submissions</div><div class="mt-2 text-3xl font-bold">{{ $stats['submission_count'] }}</div></div>
                <div class="dashboard-card"><div class="text-sm text-slate-500">Reviewed</div><div class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['reviewed_count'] }}</div></div>
                <div class="dashboard-card"><div class="text-sm text-slate-500">Pending Review</div><div class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['pending_review_count'] }}</div></div>
                <div class="dashboard-card"><div class="text-sm text-slate-500">Average Score</div><div class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($stats['average_score'], 2) }}</div></div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <div><dt class="text-sm font-medium text-slate-500">Organization</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $assignment->organization?->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Creator</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $assignment->creator?->name ?? 'System' }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Status</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst($assignment->status) }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Due Date</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ optional($assignment->due_date)->format('d M Y, h:i A') ?? 'No due date' }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Maximum Marks</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ number_format($assignment->max_marks, 2) }}</dd></div>
                    <div><dt class="text-sm font-medium text-slate-500">Resubmission</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $assignment->allow_resubmission_until_reviewed ? 'Enabled' : 'Disabled' }}</dd></div>
                </dl>
                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $assignment->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Assigned Groups</h3>
                <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @forelse($groupCompletion as $item)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="font-semibold text-slate-900">{{ $item['group']->name }}</div>
                            <div class="mt-1 text-sm text-slate-500">{{ $item['total_learners'] }} learners</div>
                            <div class="mt-3 h-2 rounded-full bg-slate-200">
                                <div class="h-2 rounded-full bg-indigo-600" style="width: {{ $item['completion_percent'] }}%"></div>
                            </div>
                            <div class="mt-2 text-sm text-slate-600">{{ $item['reviewed_submissions'] }} reviewed · {{ $item['completion_percent'] }}%</div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No groups assigned.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-lg font-semibold text-slate-900">Submissions</h3>
                    <form method="POST" action="{{ route('assignments.publish', $assignment) }}" onsubmit="return confirm('Change assignment publication status?');">
                        @csrf
                        @method('PATCH')
                        <button class="rounded-xl px-4 py-2.5 text-sm font-semibold {{ $assignment->status === 'published' ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }}">{{ $assignment->status === 'published' ? 'Unpublish' : 'Publish' }}</button>
                    </form>
                </div>

                <div class="mt-4 space-y-4">
                    @forelse($submissions as $submission)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $submission->learner?->name }}</div>
                                    <div class="mt-1 text-sm text-slate-500">Submitted {{ optional($submission->submitted_at)->format('d M Y, h:i A') ?? 'N/A' }}</div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $submission->status === 'reviewed' ? 'bg-emerald-100 text-emerald-700' : ($submission->status === 'revision_requested' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</span>
                                    <span class="text-sm text-slate-700">{{ $submission->score !== null ? number_format($submission->score, 2) . ' / ' . number_format($assignment->max_marks, 2) : 'Pending' }}</span>
                                    <a href="{{ route('assignments.submissions.review', [$assignment, $submission]) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Review</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No submissions yet.</p>
                    @endforelse
                </div>

                @if($submissions->hasPages())
                    <div class="mt-8">{{ $submissions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
