<nav class="sticky top-0 z-50 border-b border-slate-800 bg-slate-950 shadow-lg">

    @php
        $user = auth()->user();
        $hasUnreadGroupMessages = app(\App\Services\GroupChatReadService::class)->hasUnreadMessages($user);

        $isContentActive = request()->routeIs(
            'topics.*',
            'chapters.*',
            'modules.*',
            'skills.*',
            'questions.*',
            'quizzes.*',
            'assignments.*'
        );

        $isPeopleActive = request()->routeIs(
            'organization-admins.*',
            'trainers.*',
            'learners.*',
            'groups.*',
            'enrollments.*'
        );

        $isLearningActive = request()->routeIs(
            'my-learning.*',
            'my-quizzes.*',
            'my-assignments.*',
            'certificates.*',
            'courses.*',
            'topics.learn',
            'topic.completed',
            'modules.learn',
            'attempts.result',
            'chats.*',
            'study-ai.*'
        );

        $isAssignmentsActive = request()->routeIs(
            'assignments.*',
            'my-assignments.*'
        );

        $desktopLinkClass = 'rounded-lg px-3 py-2 text-sm font-medium transition';
        $desktopActiveClass = 'bg-slate-800 text-white';
        $desktopInactiveClass = 'text-slate-300 hover:bg-slate-800 hover:text-white';

        $mobileLinkClass = 'block rounded-xl px-3 py-2.5 text-sm font-medium transition';
        $mobileActiveClass = 'bg-slate-800 text-white';
        $mobileInactiveClass = 'text-slate-300 hover:bg-slate-800 hover:text-white';
    @endphp

    <div class="mx-auto max-w-7xl px-4 sm:px-6">

        <div class="flex h-16 items-center justify-between gap-3">

            {{-- Brand --}}
            <a
                href="{{ route('dashboard') }}"
                class="shrink-0 rounded-lg px-1 py-2 text-xl font-bold tracking-wide text-white transition hover:text-blue-300">

                LMS

            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex min-w-0 flex-1 items-center gap-1">

                <a
                    href="{{ route('dashboard') }}"
                    @if(request()->routeIs('dashboard')) aria-current="page" @endif
                    class="{{ $desktopLinkClass }} {{ request()->routeIs('dashboard') ? $desktopActiveClass : $desktopInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                    Dashboard

                </a>

                <a
                    href="{{ route('chats.index') }}"
                    @if(request()->routeIs('chats.*')) aria-current="page" @endif
                    class="{{ $desktopLinkClass }} {{ request()->routeIs('chats.*') ? $desktopActiveClass : $desktopInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                    <span class="inline-flex items-center gap-2">
                        Group Chat
                        @if($hasUnreadGroupMessages)
                            <span class="inline-block h-2.5 w-2.5 rounded-full bg-red-500 shadow"></span>
                        @endif
                    </span>

                </a>

                @if($user->hasAnyRole(['superadmin', 'admin', 'trainer']))

                    <details class="group relative">

                        <summary
                            class="{{ $desktopLinkClass }} {{ $isContentActive ? $desktopActiveClass : $desktopInactiveClass }} flex cursor-pointer list-none items-center gap-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500"
                            aria-haspopup="menu">

                            Content

                            <svg
                                class="h-4 w-4 transition group-open:rotate-180"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m6 9 6 6 6-6" />

                            </svg>

                        </summary>

                        <div
                            class="absolute left-0 top-full mt-2 w-56 rounded-2xl border border-slate-700 bg-slate-900 p-2 shadow-2xl">

                            <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Course Content
                            </div>

                            <a
                                href="{{ route('topics.index') }}"
                                @if(request()->routeIs('topics.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('topics.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Topics

                            </a>

                            <a
                                href="{{ route('chapters.index') }}"
                                @if(request()->routeIs('chapters.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('chapters.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Chapters

                            </a>

                            <a
                                href="{{ route('modules.index') }}"
                                @if(request()->routeIs('modules.*') && !request()->routeIs('modules.learn')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('modules.*') && !request()->routeIs('modules.learn') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Modules

                            </a>

                            <div class="my-2 border-t border-slate-800"></div>

                            <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Assessment
                            </div>

                            <a
                                href="{{ route('skills.index') }}"
                                @if(request()->routeIs('skills.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('skills.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Skills

                            </a>

                            <a
                                href="{{ route('questions.index') }}"
                                @if(request()->routeIs('questions.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('questions.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Questions

                            </a>

                            <a
                                href="{{ route('quizzes.index') }}"
                                @if(request()->routeIs('quizzes.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('quizzes.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Quizzes

                            </a>

                            <a
                                href="{{ route('assignments.index') }}"
                                @if($isAssignmentsActive) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ $isAssignmentsActive ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Assignments

                            </a>

                            @if($user->isTrainer())
                                <a
                                    href="{{ route('groups.index') }}"
                                    @if(request()->routeIs('groups.*')) aria-current="page" @endif
                                    class="{{ $mobileLinkClass }} {{ request()->routeIs('groups.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                    Groups

                                </a>
                            @endif

                        </div>

                    </details>

                @endif

                @if($user->hasAnyRole(['superadmin', 'admin']))

                    <details class="group relative">

                        <summary
                            class="{{ $desktopLinkClass }} {{ $isPeopleActive ? $desktopActiveClass : $desktopInactiveClass }} flex cursor-pointer list-none items-center gap-1">

                            People

                            <svg
                                class="h-4 w-4 transition group-open:rotate-180"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m6 9 6 6 6-6" />

                            </svg>

                        </summary>

                        <div
                            class="absolute left-0 top-full mt-2 w-60 rounded-2xl border border-slate-700 bg-slate-900 p-2 shadow-2xl">

                            <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                User Management
                            </div>

                            @if($user->hasRole('superadmin'))

                                <a
                                    href="{{ route('organization-admins.index') }}"
                                    @if(request()->routeIs('organization-admins.*')) aria-current="page" @endif
                                    class="{{ $mobileLinkClass }} {{ request()->routeIs('organization-admins.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                    Organization Admins

                                </a>

                            @endif

                            <a
                                href="{{ route('trainers.index') }}"
                                @if(request()->routeIs('trainers.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('trainers.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Trainers

                            </a>

                            <a
                                href="{{ route('learners.index') }}"
                                @if(request()->routeIs('learners.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('learners.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Learners

                            </a>

                            <div class="my-2 border-t border-slate-800"></div>

                            <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Learning Operations
                            </div>

                            <a
                                href="{{ route('groups.index') }}"
                                @if(request()->routeIs('groups.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('groups.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Groups

                            </a>

                            <a
                                href="{{ route('enrollments.index') }}"
                                @if(request()->routeIs('enrollments.*')) aria-current="page" @endif
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('enrollments.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                                Enrollments

                            </a>

                            <a
                                href="{{ route('assignments.index') }}"
                                class="{{ $mobileLinkClass }} {{ $isAssignmentsActive ? $mobileActiveClass : $mobileInactiveClass }}">

                                Assignments

                            </a>

                        </div>

                    </details>

                @endif

                @if($user->hasRole('superadmin'))

                    <a
                        href="{{ route('organizations.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('organizations.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        Organizations

                    </a>

                    <a
                        href="{{ route('organization-approvals.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('organization-approvals.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        Approvals

                    </a>

                @endif

                @if($user->hasRole('learner'))

                    <a
                        href="{{ route('my-learning.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('my-learning.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        My Learning

                    </a>

                    <a
                        href="{{ route('courses.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('courses.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        Course Catalog

                    </a>

                    <a
                        href="{{ route('my-quizzes.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('my-quizzes.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        My Quizzes

                    </a>

                    <a
                        href="{{ route('my-assignments.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('my-assignments.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        My Assignments

                    </a>

                    <a
                        href="{{ route('study-ai.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('study-ai.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        AI Study Chat

                    </a>

                    <a
                        href="{{ route('certificates.index') }}"
                        class="{{ $desktopLinkClass }} {{ request()->routeIs('certificates.*') ? $desktopActiveClass : $desktopInactiveClass }}">

                        Certificates

                    </a>

                @endif

            </div>

            {{-- Desktop Account Controls --}}
            <div class="hidden lg:flex shrink-0 items-center gap-2">

                <div class="hidden xl:block max-w-40 text-right">

                    <div class="truncate text-sm font-semibold text-slate-200">
                        {{ $user->name }}
                    </div>

                    <div class="text-xs capitalize text-slate-500">
                        {{ $user->getRoleNames()->first() ?? 'user' }}
                    </div>

                </div>

                <details class="group relative">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-800">

                        <span class="hidden xl:inline">
                            Account
                        </span>

                        <svg
                            class="h-4 w-4 transition group-open:rotate-180"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="m6 9 6 6 6-6" />

                        </svg>

                    </summary>

                    <div
                        class="absolute right-0 top-full mt-2 w-52 rounded-2xl border border-slate-700 bg-slate-900 p-2 shadow-2xl">

                        <a
                            href="{{ route('profile.edit') }}"
                            @if(request()->routeIs('profile.*')) aria-current="page" @endif
                            class="{{ $mobileLinkClass }} {{ request()->routeIs('profile.*') ? $mobileActiveClass : $mobileInactiveClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">

                            Profile Settings

                        </a>

                        <div class="my-2 border-t border-slate-800"></div>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-red-300 transition hover:bg-red-500/10 hover:text-red-200">

                                Logout

                            </button>

                        </form>

                    </div>

                </details>

            </div>

            {{-- Mobile / Zoomed Menu --}}
            <details class="group relative lg:hidden shrink-0">

                <summary
                    class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-800">

                    <span>Menu</span>

                    <svg
                        class="h-5 w-5 transition group-open:rotate-180"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="m6 9 6 6 6-6" />

                    </svg>

                </summary>

                <div
                    class="absolute right-0 top-full mt-3 w-[min(22rem,calc(100vw-2rem))] max-h-[calc(100vh-5.5rem)] overflow-y-auto rounded-2xl border border-slate-700 bg-slate-900 p-3 shadow-2xl">

                    <div class="border-b border-slate-800 px-3 pb-3">

                        <div class="truncate font-semibold text-white">
                            {{ $user->name }}
                        </div>

                        <div class="mt-1 text-xs capitalize text-slate-500">
                            {{ $user->getRoleNames()->first() ?? 'user' }}
                        </div>

                    </div>

                    <div class="mt-3 space-y-1">

                        <a
                            href="{{ route('dashboard') }}"
                            class="{{ $mobileLinkClass }} {{ request()->routeIs('dashboard') ? $mobileActiveClass : $mobileInactiveClass }}">

                            Dashboard

                        </a>

                <a
                    href="{{ route('chats.index') }}"
                    class="{{ $mobileLinkClass }} {{ request()->routeIs('chats.*') ? $mobileActiveClass : $mobileInactiveClass }}">

                            <span class="inline-flex items-center gap-2">
                                Group Chat
                                @if($hasUnreadGroupMessages)
                                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-red-500 shadow"></span>
                                @endif
                            </span>

                        </a>

                        @if($user->hasAnyRole(['superadmin', 'admin', 'trainer']))

                            <div class="px-3 pt-4 pb-1 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Content
                            </div>

                            <a href="{{ route('topics.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('topics.*') ? $mobileActiveClass : $mobileInactiveClass }}">Topics</a>
                            <a href="{{ route('chapters.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('chapters.*') ? $mobileActiveClass : $mobileInactiveClass }}">Chapters</a>
                            <a href="{{ route('modules.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('modules.*') && !request()->routeIs('modules.learn') ? $mobileActiveClass : $mobileInactiveClass }}">Modules</a>
                            <a href="{{ route('skills.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('skills.*') ? $mobileActiveClass : $mobileInactiveClass }}">Skills</a>
                            <a href="{{ route('questions.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('questions.*') ? $mobileActiveClass : $mobileInactiveClass }}">Questions</a>
                            <a href="{{ route('quizzes.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('quizzes.*') ? $mobileActiveClass : $mobileInactiveClass }}">Quizzes</a>

                        @endif

                        @if($user->hasAnyRole(['superadmin', 'admin']))

                            <div class="px-3 pt-4 pb-1 text-xs font-bold uppercase tracking-wider text-slate-500">
                                People & Groups
                            </div>

                            @if($user->hasRole('superadmin'))
                                <a href="{{ route('organization-admins.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('organization-admins.*') ? $mobileActiveClass : $mobileInactiveClass }}">Organization Admins</a>
                            @endif

                            <a href="{{ route('trainers.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('trainers.*') ? $mobileActiveClass : $mobileInactiveClass }}">Trainers</a>
                            <a href="{{ route('learners.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('learners.*') ? $mobileActiveClass : $mobileInactiveClass }}">Learners</a>
                            <a href="{{ route('groups.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('groups.*') ? $mobileActiveClass : $mobileInactiveClass }}">Groups</a>
                            <a href="{{ route('enrollments.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('enrollments.*') ? $mobileActiveClass : $mobileInactiveClass }}">Enrollments</a>

                        @endif

                        @if($user->hasRole('superadmin'))

                            <div class="px-3 pt-4 pb-1 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Platform
                            </div>

                            <a href="{{ route('organizations.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('organizations.*') ? $mobileActiveClass : $mobileInactiveClass }}">
                                Organizations
                            </a>
                            <a href="{{ route('organization-approvals.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('organization-approvals.*') ? $mobileActiveClass : $mobileInactiveClass }}">
                                Approvals
                            </a>

                        @endif

                        @if($user->hasRole('learner'))

                            <div class="px-3 pt-4 pb-1 text-xs font-bold uppercase tracking-wider text-slate-500">
                                Learning
                            </div>

                            <a href="{{ route('my-learning.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('my-learning.*') ? $mobileActiveClass : $mobileInactiveClass }}">My Learning</a>
                            <a href="{{ route('courses.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('courses.*') ? $mobileActiveClass : $mobileInactiveClass }}">Course Catalog</a>
                            <a href="{{ route('my-quizzes.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('my-quizzes.*') ? $mobileActiveClass : $mobileInactiveClass }}">My Quizzes</a>
                            <a href="{{ route('my-assignments.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('my-assignments.*') ? $mobileActiveClass : $mobileInactiveClass }}">My Assignments</a>
                            <a href="{{ route('study-ai.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('study-ai.*') ? $mobileActiveClass : $mobileInactiveClass }}">AI Study Chat</a>
                            <a href="{{ route('certificates.index') }}" class="{{ $mobileLinkClass }} {{ request()->routeIs('certificates.*') ? $mobileActiveClass : $mobileInactiveClass }}">Certificates</a>

                        @endif

                        <div class="mt-4 border-t border-slate-800 pt-3">

                            <a
                                href="{{ route('profile.edit') }}"
                                class="{{ $mobileLinkClass }} {{ request()->routeIs('profile.*') ? $mobileActiveClass : $mobileInactiveClass }}">

                                Profile Settings

                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="mt-2">

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-red-600 px-4 py-2.5 text-left text-sm font-semibold text-white transition hover:bg-red-700">

                                    Logout

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </details>

        </div>

    </div>

</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navigationDropdowns = document.querySelectorAll(
            'nav details'
        );

        navigationDropdowns.forEach((dropdown) => {
            dropdown.addEventListener('toggle', () => {
                if (!dropdown.open) {
                    return;
                }

                navigationDropdowns.forEach((otherDropdown) => {
                    if (otherDropdown !== dropdown) {
                        otherDropdown.removeAttribute('open');
                    }
                });
            });
        });

        document.addEventListener('click', (event) => {
            if (event.target.closest('nav details')) {
                return;
            }

            navigationDropdowns.forEach((dropdown) => {
                dropdown.removeAttribute('open');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') {
                return;
            }

            navigationDropdowns.forEach((dropdown) => {
                dropdown.removeAttribute('open');
            });
        });
    });
</script>
