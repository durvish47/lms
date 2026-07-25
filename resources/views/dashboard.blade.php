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
                    <div class="inline-flex rounded-full border border-cyan-300/25 bg-cyan-300/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-100">
                        {{ $roleLabel }}
                    </div>
                    <h2 class="mt-4 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-100 sm:text-base">
                        Welcome back, {{ $user->name }}. Use the cards below to move quickly between the core management areas.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 {{ $user->isSuperAdmin() ? 'lg:min-w-[22rem]' : 'sm:grid-cols-3' }}">
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-200">Role</div>
                        <div class="mt-1 text-sm font-semibold text-white">{{ $user->getRoleNames()->first() ?? 'user' }}</div>
                    </div>
                    @unless($user->isSuperAdmin())
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                            <div class="text-xs uppercase tracking-wide text-slate-200">Tenant</div>
                            <div class="mt-1 truncate text-sm font-semibold text-white">{{ $user->organization?->name ?? 'Global' }}</div>
                        </div>
                    @endunless
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center backdrop-blur">
                        <div class="text-xs uppercase tracking-wide text-slate-200">Status</div>
                        <div class="mt-1 text-sm font-semibold text-emerald-200">Active</div>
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
                    <a href="{{ route('organization-approvals.index') }}" class="page-card group flex h-full flex-col justify-between">
                        <div>
                            <div class="inline-flex rounded-2xl bg-emerald-50 p-3 text-emerald-600">
                                <x-icon name="check" class="h-7 w-7" />
                            </div>
                            <div class="mt-4 flex items-center gap-2">
                                <h3 class="text-lg font-semibold text-slate-900">Approvals</h3>
                                @if($pendingApprovalsCount > 0)
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $pendingApprovalsCount }} pending</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Review new organization requests and move them into the active tenant list.</p>
                        </div>
                        <span class="mt-6 inline-flex text-sm font-semibold text-indigo-600 group-hover:text-indigo-500">Open approvals</span>
                    </a>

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

            <section>
                <div class="page-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Recent Activity</h3>
                            <p class="mt-1 text-sm text-slate-500">Latest platform events from your organization or the full tenant network.</p>
                        </div>

                        <a href="{{ route('activities.index') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                            View full activity
                        </a>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200">
                        @if($recentActivities->isEmpty())
                            <div class="bg-slate-50 p-6">
                                <div class="flex items-start gap-4">
                                    <div class="inline-flex rounded-2xl bg-slate-200/80 p-3 text-slate-500">
                                        <x-icon name="clock" class="h-7 w-7" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-900">Nothing new to show</p>
                                        <p class="mt-1 text-sm text-slate-500">Use the cards above to continue managing your tenant.</p>
                                    </div>
                                </div>
                                <div class="mt-6">
                                    <x-skeleton-list :rows="2" />
                                </div>
                            </div>
                        @else
                            <ul class="divide-y divide-slate-200 bg-white">
                                @foreach($recentActivities as $activity)
                                    @php
                                        $toneClasses = [
                                            'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'cyan' => 'bg-cyan-50 text-cyan-600 border-cyan-100',
                                            'violet' => 'bg-violet-50 text-violet-600 border-violet-100',
                                            'amber' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'slate' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        ];
                                        $toneClass = $toneClasses[$activity['tone']] ?? $toneClasses['slate'];
                                    @endphp
                                    <li>
                                        <a href="{{ $activity['href'] }}" class="flex items-start gap-4 px-5 py-4 transition hover:bg-slate-50">
                                            <div class="inline-flex rounded-2xl border p-3 {{ $toneClass }}">
                                                <x-icon :name="$activity['icon']" class="h-6 w-6" />
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                                    <p class="font-medium text-slate-900">{{ $activity['title'] }}</p>
                                                    <span class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ optional($activity['occurred_at'])->diffForHumans() }}</span>
                                                </div>
                                                <p class="mt-1 text-sm leading-6 text-slate-500">{{ $activity['description'] }}</p>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
