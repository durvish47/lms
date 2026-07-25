<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>LMS</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700;space-grotesk:500,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-white text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-20 top-[-6rem] h-72 w-72 rounded-full bg-indigo-100/90 blur-3xl"></div>
            <div class="absolute right-[-5rem] top-12 h-96 w-96 rounded-full bg-cyan-100/80 blur-3xl"></div>
            <div class="absolute bottom-[-8rem] left-1/4 h-[24rem] w-[24rem] rounded-full bg-amber-100/70 blur-3xl"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(255,255,255,0.9),_rgba(255,255,255,0.58)_42%,_rgba(255,255,255,0.96))]"></div>
            <div class="absolute inset-0 opacity-[0.22] [background-image:linear-gradient(rgba(15,23,42,0.06)_1px,transparent_1px),linear-gradient(90deg,rgba(15,23,42,0.06)_1px,transparent_1px)] [background-size:48px_48px]"></div>
        </div>

        <div class="relative mx-auto flex min-h-screen w-full max-w-none flex-col lg:grid lg:grid-cols-[1fr_1.02fr]">
            <aside
                class="relative hidden overflow-hidden border-r border-slate-200 px-8 py-8 text-slate-900 lg:flex lg:flex-col lg:justify-between"
                style="background-image: linear-gradient(135deg, rgba(255,255,255,0.84), rgba(248,251,255,0.82)), url('{{ asset('images/back.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
            >
                <div class="absolute inset-0 bg-white/15"></div>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.92),_transparent_55%)]"></div>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/80 ring-1 ring-slate-200 shadow-sm backdrop-blur">
                            <span class="text-lg font-black tracking-tight text-indigo-700">LMS</span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.32em] text-slate-500">Learning OS</div>
                            <div class="text-base font-semibold text-slate-950">LMS</div>
                        </div>
                    </div>

                    <div class="mt-16 max-w-xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/75 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur">
                            Built for clean navigation and fast learning flow
                        </div>
                        <h1 class="mt-6 max-w-xl text-5xl font-bold tracking-tight text-slate-950" style="font-family: 'Space Grotesk', 'Instrument Sans', sans-serif;">
                            Bright, focused auth screens for a real LMS.
                        </h1>
                        <p class="mt-6 max-w-lg text-lg leading-8 text-slate-700">
                            Users can register, request an organization, and log in from a polished entry point that feels alive but never crowded.
                        </p>
                    </div>
                </div>

                <div class="relative grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-white/80 p-5 shadow-sm backdrop-blur">
                        <div class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Independent learners</div>
                        <p class="mt-2 text-sm leading-6 text-slate-700">Free registration with no organization dependency.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-white/80 p-5 shadow-sm backdrop-blur">
                        <div class="text-sm font-semibold uppercase tracking-[0.22em] text-indigo-700">Organizations</div>
                        <p class="mt-2 text-sm leading-6 text-slate-700">Requests wait for superadmin approval before features unlock.</p>
                    </div>
                </div>
            </aside>

            <main class="flex items-center justify-center px-4 py-8 sm:px-6 lg:px-10">
                <div class="w-full max-w-2xl">
                    <div class="mb-6 flex items-center justify-between lg:hidden">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <span class="text-base font-black tracking-tight text-indigo-700">LMS</span>
                            </div>
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">LMS</div>
                                <div class="text-sm font-semibold text-slate-900">LMS</div>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M10 2.5a7.5 7.5 0 1 0 0 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M12.25 6.75 15.5 10l-3.25 3.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15.25 10H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                            Login
                        </a>
                    </div>

                    <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_20px_80px_rgba(15,23,42,0.10)]">
                        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Welcome</div>
                                    <div class="mt-1 text-2xl font-bold text-slate-950">Sign in or create your account</div>
                                </div>

                                <div class="hidden items-center gap-2 rounded-full bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600 sm:flex">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Secure access
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-6 sm:px-8 sm:py-8">
                            <div class="mx-auto w-full">
                                {{ $slot }}
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
