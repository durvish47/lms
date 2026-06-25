<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $group->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $group->organization?->name ?? 'N/A' }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('groups.edit', $group) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('groups.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $group->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ ucfirst($group->status) }}
                    </span>
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        Trainers {{ $group->trainers->count() }}
                    </span>
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        Learners {{ $group->learners->count() }}
                    </span>
                </div>

                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $group->description ?: 'No description provided.' }}</p>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Trainers</h3>
                    <div class="mt-4 space-y-3">
                        @forelse($group->trainers as $trainer)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">{{ $trainer->name }}</div>
                        @empty
                            <p class="text-sm text-slate-500">No trainers assigned.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">Learners</h3>
                    <div class="mt-4 space-y-3">
                        @forelse($group->learners as $learner)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">{{ $learner->name }}</div>
                        @empty
                            <p class="text-sm text-slate-500">No learners assigned.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Delete this group only if it is empty of trainers and learners. Continue?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">Delete Group</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
