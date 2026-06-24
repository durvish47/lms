<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LMS') }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->

    <aside
        class="w-72 bg-slate-900 text-white flex flex-col">

        <div
            class="p-6 border-b border-slate-700">

            <h1
                class="text-2xl font-bold">

                LMS Portal

            </h1>

            <p
                class="text-sm text-slate-400">

                Learning Management System

            </p>

        </div>

        <nav class="flex-1 p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Dashboard
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Learning

            </div>

            <a href="{{ route('topics.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Topics
            </a>

            <a href="{{ route('chapters.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Chapters
            </a>

            <a href="{{ route('modules.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Modules
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Assessments

            </div>

            <a href="{{ route('skills.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Skills
            </a>

            <a href="{{ route('questions.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Questions
            </a>

            <a href="{{ route('quizzes.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Quizzes
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Users

            </div>

            <a href="{{ route('trainers.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Trainers
            </a>

            <a href="{{ route('learners.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Learners
            </a>

            <a href="{{ route('enrollments.index') }}"
               class="block px-4 py-3 rounded hover:bg-slate-800">
                Enrollments
            </a>

        </nav>

    </aside>

    <!-- Content -->

    <div class="flex-1">

        <!-- Top Bar -->

        <header
            class="bg-white border-b shadow-sm">

            <div
                class="flex justify-between items-center px-8 py-4">

                <div>

                    <h2
                        class="text-xl font-semibold text-slate-800">

                        {{ $title ?? 'Dashboard' }}

                    </h2>

                </div>

                <div
                    class="flex items-center gap-4">

                    <span
                        class="text-sm text-slate-600">

                        {{ auth()->user()->name }}

                    </span>

                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </header>

        <!-- Page Content -->

        <main class="p-8">

            {{ $slot }}

        </main>

    </div>

</div>

</body>

</html>