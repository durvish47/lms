<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Skills</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Manage the skills that can be attached to questions.
                </p>
            </div>

            <a
                href="{{ route('skills.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                Create Skill
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                        Skill Library
                    </h3>
                </div>

                @if($skills->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <p class="text-base font-medium text-slate-900">No skills found</p>
                        <p class="mt-1 text-sm text-slate-500">
                            Create the first skill to start tagging questions.
                        </p>
                    </div>
                @else
                    <div class="divide-y divide-slate-200">
                        @foreach($skills as $skill)
                            <div class="px-6 py-5">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h4 class="text-lg font-semibold text-slate-900">
                                                {{ $skill->name }}
                                            </h4>
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                                {{ $skill->organization?->name ?? 'Global skill' }}
                                            </span>
                                        </div>

                                        <p class="max-w-3xl text-sm leading-6 text-slate-600">
                                            {{ $skill->description ?: 'No description provided.' }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        <a
                                            href="{{ route('skills.edit', $skill) }}"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('skills.destroy', $skill) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this skill? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:border-rose-400 hover:bg-rose-100">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
