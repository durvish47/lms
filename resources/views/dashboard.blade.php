<x-app-layout>
    <x-slot name="header">
        @php
            $user = auth()->user();
            $roleLabel = $user->isSuperAdmin()
                ? 'Super Admin Dashboard'
                : ($user->isAdmin() ? 'Organization Admin Dashboard' : 'Dashboard');
        @endphp

        <div class="rounded-3xl bg-gradient-to-r from-slate-950 via-slate-900 to-slate-800 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Management</p>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">
                        {{ $roleLabel }}
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                        Welcome back, {{ $user->name }}. Use the cards below to move quickly between the core management areas.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-400">Role</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $user->getRoleNames()->first() ?? 'user' }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-400">Tenant</div>
                        <div class="mt-1 truncate text-sm font-semibold text-white">{{ $user->organization?->name ?? 'Global' }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-400">Status</div>
                        <div class="mt-1 text-sm font-semibold text-emerald-300">Active</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <a href="{{ route('assignments.index') }}" class="page-card group flex h-full flex-col justify-between">
                    <div>
                        <div class="inline-flex rounded-2xl bg-indigo-50 p-3 text-indigo-600">
                            <x-icon name="assignment" class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Assignments</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Manage assignment workflows and reviews.</p>
                    </div>
                    <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open assignments</span>
                </a>

                <a href="{{ route('topics.index') }}" class="page-card group flex h-full flex-col justify-between">
                    <div>
                        <div class="inline-flex rounded-2xl bg-cyan-50 p-3 text-cyan-600">
                            <x-icon name="topic" class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Topics</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Manage learning topics and course structure.</p>
                    </div>
                    <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open topics</span>
                </a>

                <a href="{{ route('chapters.index') }}" class="page-card group flex h-full flex-col justify-between">
                    <div>
                        <div class="inline-flex rounded-2xl bg-amber-50 p-3 text-amber-600">
                            <x-icon name="chapter" class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Chapters</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Organize chapter content and sequencing.</p>
                    </div>
                    <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open chapters</span>
                </a>

                <a href="{{ route('modules.index') }}" class="page-card group flex h-full flex-col justify-between">
                    <div>
                        <div class="inline-flex rounded-2xl bg-emerald-50 p-3 text-emerald-600">
                            <x-icon name="module" class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Modules</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Manage lessons and learning resources.</p>
                    </div>
                    <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open modules</span>
                </a>

                <a href="{{ route('quizzes.index') }}" class="page-card group flex h-full flex-col justify-between">
                    <div>
                        <div class="inline-flex rounded-2xl bg-violet-50 p-3 text-violet-600">
                            <x-icon name="quiz" class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Quizzes</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Create and manage assessments.</p>
                    </div>
                    <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open quizzes</span>
                </a>

                @if($user->isSuperAdmin())
                    <a href="{{ route('organizations.index') }}" class="page-card group flex h-full flex-col justify-between">
                        <div>
                            <div class="inline-flex rounded-2xl bg-slate-100 p-3 text-slate-700">
                                <x-icon name="organization" class="h-7 w-7" />
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">Organizations</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Manage tenant organizations and lifecycle status.</p>
                        </div>
                        <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open organizations</span>
                    </a>
                @endif
            </section>

            <section class="grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,0.9fr)]">
                <div class="page-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Quick Actions</h3>
                            <p class="mt-1 text-sm text-slate-500">Jump straight to the modules used most often.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <a href="{{ route('topics.index') }}" class="btn-secondary justify-start"><x-icon name="topic" class="h-4 w-4" />Topics</a>
                        <a href="{{ route('questions.index') }}" class="btn-secondary justify-start"><x-icon name="quiz" class="h-4 w-4" />Questions</a>
                        <a href="{{ route('skills.index') }}" class="btn-secondary justify-start"><x-icon name="target" class="h-4 w-4" />Skills</a>
                        <a href="{{ route('enrollments.index') }}" class="btn-secondary justify-start"><x-icon name="users" class="h-4 w-4" />Enrollments</a>
                        <a href="{{ route('my-learning.index') }}" class="btn-secondary justify-start"><x-icon name="learning" class="h-4 w-4" />My Learning</a>
                        <a href="{{ route('assignments.index') }}" class="btn-secondary justify-start"><x-icon name="assignment" class="h-4 w-4" />Assignments</a>
                    </div>
                </div>

                <div class="page-card">
                    <h3 class="text-xl font-semibold text-slate-900">Recent Activity</h3>
                    <p class="mt-1 text-sm text-slate-500">There is no platform activity feed wired into this dashboard yet.</p>

                    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                        <div class="mx-auto inline-flex rounded-2xl bg-slate-200/70 p-3 text-slate-500">
                            <x-icon name="clock" class="h-7 w-7" />
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-900">Nothing new to show</p>
                        <p class="mt-1 text-sm text-slate-500">Use the quick actions to continue managing your tenant.</p>
                        <div class="mt-6">
                            <x-skeleton-list :rows="2" />
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
