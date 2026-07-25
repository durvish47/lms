<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'LMS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700;space-grotesk:500,700" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { font-family: 'Instrument Sans', system-ui, sans-serif; margin: 0; }
            </style>
        @endif

        <style>
            @keyframes floaty {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            @keyframes drift {
                0%, 100% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(14px, -18px) scale(1.03); }
            }

            @keyframes riseIn {
                from {
                    opacity: 0;
                    transform: translateY(18px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .floaty {
                animation: floaty 6s ease-in-out infinite;
            }

            .drift {
                animation: drift 11s ease-in-out infinite;
            }

            .rise-in {
                animation: riseIn 700ms ease-out both;
            }

            .rise-delay-1 { animation-delay: 120ms; }
            .rise-delay-2 { animation-delay: 220ms; }
            .rise-delay-3 { animation-delay: 320ms; }
            .rise-delay-4 { animation-delay: 420ms; }

            .soft-grid {
                background-image:
                    linear-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(15, 23, 42, 0.05) 1px, transparent 1px);
                background-size: 44px 44px;
            }
        </style>
    </head>
    <body class="min-h-screen overflow-x-hidden bg-white text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-24 top-[-7rem] h-80 w-80 rounded-full bg-cyan-200/50 blur-3xl drift"></div>
            <div class="absolute right-[-6rem] top-20 h-[26rem] w-[26rem] rounded-full bg-indigo-200/50 blur-3xl floaty"></div>
            <div class="absolute bottom-[-8rem] left-1/4 h-[24rem] w-[24rem] rounded-full bg-amber-100/80 blur-3xl drift"></div>
            <div class="absolute inset-0 soft-grid opacity-[0.38]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(255,255,255,0.92),_rgba(255,255,255,0.62)_32%,_rgba(255,255,255,0.95)_74%)]"></div>
        </div>

        <div class="relative">
            <header class="mx-auto flex w-full max-w-none flex-col gap-4 px-4 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-10">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <span class="text-lg font-black tracking-tight text-indigo-700">L</span>
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">LMS</div>
                        <div class="text-base font-semibold text-slate-900">{{ config('app.name', 'LMS') }}</div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if (Route::has('organization-request.create'))
                        <a href="{{ route('organization-request.create') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                            Request Organization
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-indigo-100">
                            Register Free
                        </a>
                    @endif

                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-800">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M10 2.5a7.5 7.5 0 1 0 0 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M12.25 6.75 15.5 10l-3.25 3.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15.25 10H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                            Login
                        </a>
                    @endif
                </div>
            </header>

            <main class="mx-auto w-full max-w-none px-4 pb-16 pt-2 sm:px-6 lg:px-10 lg:pb-24">
                <section class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
                    <div class="max-w-3xl">
                        <div class="rise-in inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            Built for admins, trainers, and learners in one place
                        </div>

                        <h1 class="rise-in rise-delay-1 mt-6 text-5xl font-bold tracking-tight text-slate-950 sm:text-6xl lg:text-7xl" style="font-family: 'Space Grotesk', 'Instrument Sans', sans-serif;">
                            A learning platform with room to breathe.
                        </h1>

                        <p class="rise-in rise-delay-2 mt-6 max-w-2xl text-lg leading-8 text-slate-600 sm:text-xl">
                            Manage topics, chapters, modules, quizzes, assignments, certificates, and learner progress from one polished product. The UX is built for search, clarity, and fast navigation even when the data set grows.
                        </p>

                        <div class="rise-in rise-delay-3 mt-8 flex flex-col gap-3 sm:flex-row">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-500">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                        <path d="M10 2.5a7.5 7.5 0 1 0 0 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <path d="M12.25 6.75 15.5 10l-3.25 3.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15.25 10H7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    Login now
                                </a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                                    Register Free
                                </a>
                            @endif
                            <a href="#features" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                                Explore features
                            </a>
                        </div>

                        <div class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rise-in rise-delay-1 rounded-3xl border border-slate-200 bg-white/90 p-5 shadow-sm backdrop-blur">
                                <div class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-600">Search-first</div>
                                <div class="mt-2 text-2xl font-bold text-slate-900">Fast lookups</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Find records without oversized dropdowns or hidden choices.</p>
                            </div>
                            <div class="rise-in rise-delay-2 rounded-3xl border border-slate-200 bg-white/90 p-5 shadow-sm backdrop-blur">
                                <div class="text-sm font-semibold uppercase tracking-[0.22em] text-indigo-600">Popup UX</div>
                                <div class="mt-2 text-2xl font-bold text-slate-900">Clean layouts</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Large filter sets stay searchable and visually contained.</p>
                            </div>
                            <div class="rise-in rise-delay-3 rounded-3xl border border-slate-200 bg-white/90 p-5 shadow-sm backdrop-blur">
                                <div class="text-sm font-semibold uppercase tracking-[0.22em] text-amber-600">Learning flow</div>
                                <div class="mt-2 text-2xl font-bold text-slate-900">Course-ready</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Topics, assessments, and certificates work as one journey.</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -inset-6 rounded-[2.5rem] bg-gradient-to-br from-indigo-100 via-cyan-50 to-amber-50 blur-2xl"></div>
                        <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_20px_80px_rgba(15,23,42,0.10)]">
                            <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <div>
                                    <div class="text-xs uppercase tracking-[0.25em] text-slate-400">Learning command center</div>
                                    <div class="mt-1 text-lg font-semibold text-slate-900">Everything visible, nothing cramped</div>
                                </div>
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Live</span>
                            </div>

                            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                                <div class="floaty rounded-[1.5rem] border border-cyan-100 bg-gradient-to-br from-cyan-50 to-white p-5">
                                    <svg viewBox="0 0 120 120" class="h-14 w-14 text-cyan-500" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="60" cy="60" r="46" stroke="currentColor" stroke-width="6" opacity="0.15"/>
                                        <path d="M40 70c8-12 12-18 20-18s12 6 20 18" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                                        <circle cx="51" cy="48" r="5" fill="currentColor"/>
                                        <circle cx="69" cy="48" r="5" fill="currentColor"/>
                                    </svg>
                                    <div class="mt-4 text-sm font-semibold uppercase tracking-[0.22em] text-cyan-600">Topics</div>
                                    <div class="mt-2 text-3xl font-bold text-slate-900">Published paths</div>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">Chapters and modules are structured for quick learner navigation.</p>
                                </div>

                                <div class="floaty rounded-[1.5rem] border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white p-5" style="animation-delay: 180ms;">
                                    <svg viewBox="0 0 120 120" class="h-14 w-14 text-indigo-500" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="22" y="28" width="76" height="64" rx="18" stroke="currentColor" stroke-width="6" opacity="0.15"/>
                                        <path d="M40 48h40M40 64h26" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                                        <circle cx="83" cy="62" r="10" fill="currentColor" opacity="0.18"/>
                                    </svg>
                                    <div class="mt-4 text-sm font-semibold uppercase tracking-[0.22em] text-indigo-600">Assessments</div>
                                    <div class="mt-2 text-3xl font-bold text-slate-900">Quiz flow</div>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">Final assessments and question banks are part of the course journey.</p>
                                </div>

                                <div class="rounded-[1.5rem] border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                                            <span class="text-xl font-bold">%</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold uppercase tracking-[0.22em] text-emerald-600">Progress</div>
                                            <div class="text-2xl font-bold text-slate-900">Visible at a glance</div>
                                        </div>
                                    </div>
                                    <p class="mt-4 text-sm leading-6 text-slate-600">Learners always know where they are and what comes next.</p>
                                </div>

                                <div class="rounded-[1.5rem] border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                            <span class="text-xl font-bold">+</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold uppercase tracking-[0.22em] text-amber-600">Recognition</div>
                                            <div class="text-2xl font-bold text-slate-900">Certificates and badges</div>
                                        </div>
                                    </div>
                                    <p class="mt-4 text-sm leading-6 text-slate-600">Completion feels meaningful, not just like a status change.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="features" class="mt-20 grid gap-6 md:grid-cols-3">
                    <div class="rise-in rise-delay-1 rounded-[2rem] border border-slate-200 bg-white p-7 shadow-sm">
                        <div class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Content</div>
                        <h2 class="mt-3 text-2xl font-bold text-slate-950">Roomier creation screens</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-600">The interface is designed to avoid crowding, especially when selecting large sets of records or managing course content.</p>
                    </div>
                    <div class="rise-in rise-delay-2 rounded-[2rem] border border-slate-200 bg-white p-7 shadow-sm">
                        <div class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Workflow</div>
                        <h2 class="mt-3 text-2xl font-bold text-slate-950">Soft motion, not noise</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-600">Subtle float, fade, and reveal effects make the landing page feel alive without becoming distracting.</p>
                    </div>
                    <div class="rise-in rise-delay-3 rounded-[2rem] border border-slate-200 bg-white p-7 shadow-sm">
                        <div class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Navigation</div>
                        <h2 class="mt-3 text-2xl font-bold text-slate-950">Login stays front and center</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-600">Users can immediately enter the system from the header or the hero section, with no ambiguity.</p>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
