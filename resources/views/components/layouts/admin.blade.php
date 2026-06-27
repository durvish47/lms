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

<body class="bg-slate-100 font-sans antialiased">

<div class="flex min-h-screen">

    <a href="#admin-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-slate-900 focus:shadow-lg">
        Skip to main content
    </a>

    <!-- Sidebar -->

    <aside
        class="flex w-72 flex-col bg-slate-900 text-white shadow-2xl shadow-slate-950/25"
        aria-label="Admin sidebar">

        <div
            class="border-b border-slate-700/80 p-6">

            <h1
                class="text-2xl font-bold tracking-tight">

                LMS Portal

            </h1>

            <p
                class="text-sm text-slate-400">

                Learning Management System

            </p>

        </div>

        <nav class="flex-1 space-y-2 p-4" aria-label="Admin navigation">

            <a href="{{ route('dashboard') }}"
                class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Dashboard
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Learning

            </div>

            <a href="{{ route('topics.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Topics
            </a>

            <a href="{{ route('chapters.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Chapters
            </a>

            <a href="{{ route('modules.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Modules
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Assessments

            </div>

            <a href="{{ route('skills.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Skills
            </a>

            <a href="{{ route('questions.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Questions
            </a>

            <a href="{{ route('quizzes.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Quizzes
            </a>

            <a href="{{ route('assignments.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Assignments
            </a>

            <div
                class="text-xs uppercase text-slate-400 mt-6 mb-2 px-4">

                Users

            </div>

            <a href="{{ route('trainers.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Trainers
            </a>

            <a href="{{ route('learners.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Learners
            </a>

            <a href="{{ route('enrollments.index') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                Enrollments
            </a>

        </nav>

    </aside>

    <!-- Content -->

    <div class="flex-1">

        <!-- Top Bar -->

        <header
            class="border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">

            <div
                class="flex items-center justify-between px-8 py-4">

                <div>

                    <h2
                        class="text-xl font-semibold tracking-tight text-slate-900">

                        {{ $title ?? 'Dashboard' }}

                    </h2>

                </div>

                <div
                    class="flex items-center gap-4">

                    <span
                        class="text-sm font-medium text-slate-600">

                        {{ auth()->user()->name }}

                    </span>

                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-rose-500 hover:shadow-md">

                            Logout

                        </button>

                    </form>

                </div>

            </div>

        </header>

        <!-- Page Content -->

        <div class="pointer-events-none fixed right-4 top-4 z-50 flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-3">
            @if(session('success'))
                <x-flash-toast type="success" :message="session('success')" />
            @endif

            @if(session('error'))
                <x-flash-toast type="error" :message="session('error')" />
            @endif
        </div>

        <main id="admin-content" class="space-y-6 p-8" tabindex="-1">

            @if($errors->any())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 shadow-sm" role="alert" aria-live="assertive">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}

        </main>

    </div>

</div>

</body>

</html>
