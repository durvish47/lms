<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Groups</h2>
                <p class="mt-1 text-sm text-slate-500">Manage training groups and their membership.</p>
            </div>

            <a href="{{ route('groups.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Group</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($groups as $group)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $group->name }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $group->organization?->name ?? 'N/A' }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $group->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ ucfirst($group->status) }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $group->description ?: 'No description provided.' }}</p>

                        <div class="mt-4 space-y-2 text-sm text-slate-600">
                            <div>Trainers: <span class="font-semibold text-slate-900">{{ $group->trainers->count() }}</span></div>
                            <div>Learners: <span class="font-semibold text-slate-900">{{ $group->learners->count() }}</span></div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('groups.show', $group) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            <a href="{{ route('groups.edit', $group) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No groups found.</p>
                    </div>
                @endforelse
            </div>

            @if($groups->hasPages())
                <div class="mt-8">
                    {{ $groups->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
