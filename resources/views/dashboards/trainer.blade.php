<x-app-layout>
    <x-slot name="header">
        <div class="rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-slate-800 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-200">Trainer</p>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">Training Dashboard</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-100 sm:text-base">Track content, learners, and assessment activity from one place.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-200">Learners</div>
                        <div class="mt-1 text-3xl font-semibold text-white">{{ $learners }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-200">Avg Score</div>
                        <div class="mt-1 text-3xl font-semibold text-white">{{ $averageScore }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">
                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-cyan-50 p-3 text-cyan-600">
                        <x-icon name="topic" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Topics</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $topics }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-violet-50 p-3 text-violet-600">
                        <x-icon name="quiz" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Questions</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $questions }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-indigo-50 p-3 text-indigo-600">
                        <x-icon name="quiz" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Quizzes</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $quizzes }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-emerald-50 p-3 text-emerald-600">
                        <x-icon name="users" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Learners</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $learners }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-amber-50 p-3 text-amber-600">
                        <x-icon name="assignment" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Attempts</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $attempts }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-fuchsia-50 p-3 text-fuchsia-600">
                        <x-icon name="target" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Avg Score</div>
                    <div class="mt-2 text-3xl font-semibold text-indigo-600">{{ $averageScore }}%</div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]">
                <div class="page-card">
                    <h3 class="text-xl font-semibold text-slate-900">Quick Actions</h3>
                    <p class="mt-1 text-sm text-slate-500">Jump into the main trainer tools.</p>

                    <div class="mt-6 space-y-3">
                        <a href="{{ route('topics.index') }}" class="btn-primary w-full">
                            <x-icon name="topic" class="h-4 w-4" />
                            Topics
                        </a>
                        <a href="{{ route('learners.index') }}" class="btn-secondary w-full">
                            <x-icon name="users" class="h-4 w-4" />
                            Learners
                        </a>
                        <a href="{{ route('groups.index') }}" class="btn-secondary w-full">
                            <x-icon name="organization" class="h-4 w-4" />
                            Groups
                        </a>
                        <a href="{{ route('chats.index') }}" class="btn-secondary w-full">
                            <x-icon name="users" class="h-4 w-4" />
                            Group Chat
                        </a>
                        <a href="{{ route('assignments.index') }}" class="btn-secondary w-full">
                            <x-icon name="assignment" class="h-4 w-4" />
                            Assignments
                        </a>
                    </div>
                </div>

                <div class="page-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Recent Attempts</h3>
                            <p class="mt-1 text-sm text-slate-500">Latest quiz activity from your organization.</p>
                        </div>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Learner</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Quiz</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Score</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Result</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @forelse($recentAttempts as $attempt)
                                        <tr class="transition-colors duration-200 hover:bg-slate-50">
                                            <td class="px-4 py-3 text-sm text-slate-700">{{ $attempt->user->name }}</td>
                                            <td class="px-4 py-3 text-sm text-slate-700">{{ $attempt->quiz->title }}</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $attempt->score_percentage }}%</td>
                                            <td class="px-4 py-3">
                                                @if($attempt->is_passed)
                                                    <span class="badge-success inline-flex items-center gap-1">
                                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                                        Passed
                                                    </span>
                                                @else
                                                    <span class="badge-danger inline-flex items-center gap-1">
                                                        <x-icon name="error" class="h-3.5 w-3.5" />
                                                        Failed
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-10 text-center text-sm text-slate-500">
                                                No quiz attempts yet.
                                                <div class="mt-6">
                                                    <x-skeleton-list :rows="2" />
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
