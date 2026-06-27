<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LMS') }}</title>

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-slate-100 font-sans antialiased">

    <div class="min-h-screen">

        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-slate-900 focus:shadow-lg">
            Skip to main content
        </a>

        @include('layouts.navigation')

        <div class="pointer-events-none fixed right-4 top-4 z-50 flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-3">
            @if(session('success'))
                <x-flash-toast type="success" :message="session('success')" />
            @endif

            @if(session('error'))
                <x-flash-toast type="error" :message="session('error')" />
            @endif
        </div>

        @isset($header)

            <div class="border-b border-slate-200 bg-white/95 backdrop-blur">

                <div
                    class="mx-auto max-w-7xl px-6 py-5">

                    {{ $header }}

                </div>

            </div>

        @endisset

        <main
            id="main-content"
            class="mx-auto max-w-7xl px-6 py-8"
            tabindex="-1">

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 shadow-sm" role="alert" aria-live="assertive">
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

</body>

</html>
