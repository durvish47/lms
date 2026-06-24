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

        @include('layouts.navigation')

        @isset($header)

            <div class="bg-white border-b">

                <div
                    class="max-w-7xl mx-auto px-6 py-5">

                    {{ $header }}

                </div>

            </div>

        @endisset

        <main
            class="max-w-7xl mx-auto px-6 py-8">

            {{ $slot }}

        </main>

    </div>

</body>

</html>