<x-app-layout>

<x-slot name="header">

    <div>

        <h2 class="text-3xl font-bold text-slate-900">
            Learning Management System
        </h2>

        <p class="text-slate-500 mt-1">
            Welcome back, {{ auth()->user()->name }}
        </p>

    </div>

</x-slot>

<div class="py-8">

    <div class="max-w-7xl mx-auto">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <a
                href="{{ route('topics.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    📚
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Topics
                </h3>

                <p class="text-slate-500 mt-2">
                    Manage learning topics and courses.
                </p>

            </a>

            <a
                href="{{ route('chapters.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    📖
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Chapters
                </h3>

                <p class="text-slate-500 mt-2">
                    Organize course chapters.
                </p>

            </a>

            <a
                href="{{ route('modules.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    🎓
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Modules
                </h3>

                <p class="text-slate-500 mt-2">
                    Manage lessons and learning resources.
                </p>

            </a>

            <a
                href="{{ route('quizzes.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    📝
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Quizzes
                </h3>

                <p class="text-slate-500 mt-2">
                    Create and manage assessments.
                </p>

            </a>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mt-6">

            <a
                href="{{ route('questions.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    ❓
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Questions
                </h3>

                <p class="text-slate-500 mt-2">
                    Manage question bank.
                </p>

            </a>

            <a
                href="{{ route('skills.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    🧠
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Skills
                </h3>

                <p class="text-slate-500 mt-2">
                    Manage learning skills.
                </p>

            </a>

            <a
                href="{{ route('enrollments.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    👥
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Enrollments
                </h3>

                <p class="text-slate-500 mt-2">
                    Assign learners to topics.
                </p>

            </a>

            <a
                href="{{ route('my-learning.index') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition">

                <div class="text-4xl mb-4">
                    🚀
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    My Learning
                </h3>

                <p class="text-slate-500 mt-2">
                    Continue your learning journey.
                </p>

            </a>

        </div>

    </div>

</div>

</x-app-layout>
