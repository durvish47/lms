<nav class="bg-slate-900 border-b border-slate-800 shadow-lg">

<div class="max-w-7xl mx-auto px-6">

    <div class="flex justify-between items-center h-16">

        <div class="flex items-center gap-8">

            <a
                href="{{ route('dashboard') }}"
                class="text-white text-xl font-bold">

                LMS

            </a>

            <div class="hidden md:flex items-center gap-6">

                <a
                    href="{{ route('dashboard') }}"
                    class="text-slate-300 hover:text-white transition">

                    Dashboard

                </a>

                @if(
                    auth()->user()->hasAnyRole([
                        'superadmin',
                        'admin',
                        'trainer'
                    ])
                )

                    <a
                        href="{{ route('topics.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Topics

                    </a>

                    <a
                        href="{{ route('chapters.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Chapters

                    </a>

                    <a
                        href="{{ route('modules.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Modules

                    </a>

                    <a
                        href="{{ route('skills.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Skills

                    </a>

                    <a
                        href="{{ route('questions.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Questions

                    </a>

                    <a
                        href="{{ route('quizzes.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Quizzes

                    </a>

                @endif

                @if(
                    auth()->user()->hasAnyRole([
                        'superadmin',
                        'admin'
                    ])
                )

                    <a
                        href="{{ route('enrollments.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Enrollments

                    </a>

                    <a
                        href="{{ route('learners.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Learners

                    </a>

                    <a
                        href="{{ route('groups.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Groups

                    </a>

                    <a
                        href="{{ route('trainers.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Trainers

                    </a>

                @endif

                @if(auth()->user()->hasRole('superadmin'))

                    <a
                        href="{{ route('organizations.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        Organizations

                    </a>

                @endif

                @if(auth()->user()->hasRole('learner'))

                    <a
                        href="{{ route('my-learning.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        My Learning

                    </a>

                    <a
                        href="{{ route('my-quizzes.index') }}"
                        class="text-slate-300 hover:text-white transition">

                        My Quizzes

                    </a>

                @endif

            </div>

        </div>

        <div class="flex items-center gap-4">

            <div class="text-right">

                <div class="text-slate-200 text-sm font-medium">

                    {{ Auth::user()->name }}

                </div>

                <div class="text-slate-400 text-xs">

                    @if(auth()->user()->hasRole('superadmin'))
                        Super Admin
                    @elseif(auth()->user()->hasRole('admin'))
                        Admin
                    @elseif(auth()->user()->hasRole('trainer'))
                        Trainer
                    @elseif(auth()->user()->hasRole('learner'))
                        Learner
                    @endif

                </div>

            </div>

            <a
                href="{{ route('profile.edit') }}"
                class="text-slate-300 hover:text-white transition">

                Profile

            </a>

            <form
                method="POST"
                action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">

                    Logout

                </button>

            </form>

        </div>

    </div>

</div>

</nav>
