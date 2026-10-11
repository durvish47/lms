<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Groups</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ auth()->user()->isTrainer() ? 'Review your assigned groups and their learning activity.' : 'Manage training groups and their membership.' }}
                </p>
            </div>

            @if(auth()->user()->hasAnyRole(['superadmin', 'admin']))
                <a href="{{ route('groups.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Group</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <label for="groups-search" class="sr-only">Search groups</label>
                <input id="groups-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search groups" class="rounded-xl border-slate-300">
                <label for="groups-status" class="sr-only">Group status</label>
                <select id="groups-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                @if(auth()->user()->hasAnyRole(['superadmin', 'admin']))
                    <x-searchable-multi-select
                        name="trainer_ids"
                        label="Trainers"
                        placeholder="Select trainers"
                        :options="$trainers->map(fn ($trainer) => ['value' => $trainer->id, 'label' => $trainer->name])"
                        :selected="request()->collect('trainer_ids')->map(fn ($id) => (string) $id)->all()"
                    />
                @endif
                @if(auth()->user()->isSuperAdmin())
                    <x-searchable-multi-select
                        name="organization_ids"
                        label="Organizations"
                        placeholder="Select organizations"
                        :options="$organizations->map(fn ($organization) => ['value' => $organization->id, 'label' => $organization->name])"
                        :selected="request()->collect('organization_ids')->map(fn ($id) => (string) $id)->all()"
                    />
                @endif
                <div class="flex gap-2 {{ auth()->user()->isSuperAdmin() || auth()->user()->hasAnyRole(['superadmin', 'admin']) ? '' : 'md:col-span-2' }}">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('groups.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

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
                            <a href="{{ route('chats.show', $group) }}" class="inline-flex items-center justify-center rounded-xl border border-indigo-300 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">Chat</a>
                            @if(auth()->user()->hasAnyRole(['superadmin', 'admin']))
                                <a href="{{ route('groups.edit', $group) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                @if($group->trainers->isEmpty() && $group->learners->isEmpty())
                                    <form method="POST" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Delete this group only if it is empty of trainers and learners. Continue?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-xl border border-rose-300 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">Delete</button>
                                    </form>
                                @endif
                            @endif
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
