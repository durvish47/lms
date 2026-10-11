<x-app-layout>
    <x-slot name="header">
        <div class="rounded-3xl bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-50">Learner</p>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">
                        Welcome back, {{ auth()->user()->name }}
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-indigo-50 sm:text-base">
                        Keep learning, track your progress, and return to your current courses quickly.
                    </p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/10 px-6 py-5 text-center backdrop-blur">
                    <div class="text-xs uppercase tracking-[0.2em] text-indigo-50">Overall Progress</div>
                    <div class="mt-2 text-5xl font-semibold sm:text-6xl">{{ $totalProgress }}%</div>
                    <div class="mt-2 text-sm text-indigo-50">Across active enrollments</div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-cyan-50 p-3 text-cyan-600">
                        <x-icon name="learning" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Enrolled Topics</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $enrolledTopics }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-emerald-50 p-3 text-emerald-600">
                        <x-icon name="check" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Completed Modules</div>
                    <div class="mt-2 text-3xl font-semibold text-emerald-600">{{ $completedModules }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-amber-50 p-3 text-amber-600">
                        <x-icon name="clock" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Pending Modules</div>
                    <div class="mt-2 text-3xl font-semibold text-amber-600">{{ $pendingModules }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-violet-50 p-3 text-violet-600">
                        <x-icon name="trophy" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Best Quiz Score</div>
                    <div class="mt-2 text-3xl font-semibold text-indigo-600">{{ $bestScore }}%</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-slate-100 p-3 text-slate-700">
                        <x-icon name="quiz" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Quiz Attempts</div>
                    <div class="mt-2 text-3xl font-semibold text-blue-600">{{ $quizAttempts }}</div>
                </div>

                <div class="page-card">
                    <div class="inline-flex rounded-2xl bg-fuchsia-50 p-3 text-fuchsia-600">
                        <x-icon name="target" class="h-7 w-7" />
                    </div>
                    <div class="mt-4 text-sm font-medium text-slate-500">Average Score</div>
                    <div class="mt-2 text-3xl font-semibold text-purple-600">{{ $averageScore }}%</div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,0.85fr)]">
                <div class="page-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Continue Learning</h3>
                            <p class="mt-1 text-sm text-slate-500">Pick up where you left off in your active enrollments.</p>
                        </div>

                        <a href="{{ route('my-learning.index') }}" class="btn-primary">
                            <x-icon name="learning" class="h-4 w-4" />
                            Open My Learning
                        </a>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse($activeEnrollments as $enrollment)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <h4 class="text-base font-semibold text-slate-900">{{ $enrollment->topic?->title }}</h4>
                                        <p class="mt-1 text-sm text-slate-500">{{ ucfirst($enrollment->status) }}</p>
                                    </div>

                                    <span class="badge-success inline-flex items-center gap-1">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Active
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <div class="mb-2 flex items-center justify-between text-sm text-slate-500">
                                        <span>Progress</span>
                                        <span class="font-semibold text-slate-900">{{ $enrollment->progress_percent ?? 0 }}%</span>
                                    </div>
                                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-blue-600" style="width: {{ $enrollment->progress_percent ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                                <div class="mx-auto inline-flex rounded-2xl bg-slate-200/70 p-3 text-slate-500">
                                    <x-icon name="learning" class="h-8 w-8" />
                                </div>
                                <h4 class="mt-4 text-lg font-semibold text-slate-900">No active enrollments found</h4>
                                <p class="mt-2 text-sm text-slate-500">Browse the course catalog to get started.</p>
                                <a href="{{ route('courses.index') }}" class="btn-primary mt-5">
                                    <x-icon name="topic" class="h-4 w-4" />
                                    Browse Courses
                                </a>
                                <div class="mt-6">
                                    <x-skeleton-list :rows="2" />
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="page-card">
                        <h3 class="text-xl font-semibold text-slate-900">Quick Actions</h3>
                        <p class="mt-1 text-sm text-slate-500">Jump to the tools you use most often.</p>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('my-learning.index') }}" class="btn-primary w-full">
                                <x-icon name="learning" class="h-4 w-4" />
                                Continue Learning
                            </a>
                            <a href="{{ route('courses.index') }}" class="btn-secondary w-full">
                                <x-icon name="topic" class="h-4 w-4" />
                                Browse Courses
                            </a>
                            <a href="{{ route('my-assignments.index') }}" class="btn-secondary w-full">
                                <x-icon name="assignment" class="h-4 w-4" />
                                Submit Assignments
                            </a>
                            <a href="{{ route('chats.index') }}" class="btn-secondary w-full">
                                <x-icon name="users" class="h-4 w-4" />
                                Group Chat
                            </a>
                            <a href="{{ route('study-ai.index') }}" class="btn-secondary w-full">
                                <x-icon name="learning" class="h-4 w-4" />
                                AI Study Chat
                            </a>
                            <a href="{{ route('my-quizzes.index') }}" class="btn-secondary w-full">
                                <x-icon name="quiz" class="h-4 w-4" />
                                My Quizzes
                            </a>
                            <a href="{{ route('certificates.index') }}" class="btn-secondary w-full">
                                <x-icon name="certificate" class="h-4 w-4" />
                                Certificates
                            </a>
                        </div>
                    </div>

                    <div class="page-card">
                        <h3 class="text-xl font-semibold text-slate-900">Achievements</h3>
                        <p class="mt-1 text-sm text-slate-500">Your earned badges at a glance.</p>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            @forelse(auth()->user()->badges as $badge)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-center transition-all duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md">
                                    <div class="mx-auto inline-flex rounded-2xl bg-slate-100 p-3 text-slate-700">
                                        <x-icon name="certificate" class="h-7 w-7" />
                                    </div>
                                    <div class="mt-2 text-sm font-semibold text-slate-900">{{ $badge->title }}</div>
                                </div>
                            @empty
                                <div class="col-span-2 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                                    <div class="mx-auto inline-flex rounded-2xl bg-slate-200/70 p-3 text-slate-500">
                                        <x-icon name="certificate" class="h-7 w-7" />
                                    </div>
                                    <p class="mt-3 text-sm font-medium text-slate-900">No badges yet</p>
                                    <p class="mt-1 text-sm text-slate-500">Complete courses and quizzes to earn achievements.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="page-card">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900">Recent Quiz Activity</h3>
                        <p class="mt-1 text-sm text-slate-500">A quick look at your latest attempts and outcomes.</p>
                    </div>
                </div>

                <div class="mt-6">
                    @forelse($recentAttempts as $attempt)
                        <div class="flex flex-col gap-4 border-b border-slate-200 py-4 last:border-b-0 sm:flex-row sm:items-center">
                            <div class="inline-flex rounded-2xl {{ $attempt->is_passed ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} p-3">
                                <x-icon :name="$attempt->is_passed ? 'trophy' : 'error'" class="h-7 w-7" />
                            </div>

                            <div class="flex-1">
                                <div class="font-semibold text-slate-900">{{ $attempt->quiz?->title }}</div>
                                <div class="mt-1 text-sm text-slate-500">
                                    Score: {{ $attempt->score_percentage }}% • {{ $attempt->created_at->format('d M Y') }}
                                </div>
                            </div>

                            @if($attempt->is_passed)
                                <span class="badge-success self-start sm:self-auto">Passed</span>
                            @else
                                <span class="badge-danger self-start sm:self-auto">Failed</span>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                            <div class="mx-auto inline-flex rounded-2xl bg-slate-200/70 p-3 text-slate-500">
                                <x-icon name="clock" class="h-8 w-8" />
                            </div>
                            <p class="mt-3 text-sm font-medium text-slate-900">No quiz attempts yet</p>
                            <p class="mt-1 text-sm text-slate-500">Your recent activity will appear here after you take a quiz.</p>
                            <div class="mt-6">
                                <x-skeleton-list :rows="2" />
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
