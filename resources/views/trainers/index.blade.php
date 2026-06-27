<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Trainers</h2>
                <p class="mt-1 text-sm text-slate-500">Manage trainer accounts and organization assignments.</p>
            </div>

            <a href="{{ route('trainers.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Trainer</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <label for="trainers-search" class="sr-only">Search trainers</label>
                <input id="trainers-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search trainers" class="rounded-xl border-slate-300">
                <label for="trainers-status" class="sr-only">Trainer status</label>
                <select id="trainers-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                @if(auth()->user()->isSuperAdmin())
                    <label for="trainers-organization" class="sr-only">Organization</label>
                    <select id="trainers-organization" name="organization_id" class="rounded-xl border-slate-300">
                        <option value="">All Organizations</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="flex gap-2 {{ auth()->user()->isSuperAdmin() ? '' : 'md:col-span-2' }}">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('trainers.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Email</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Organization</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($trainers as $trainer)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $trainer->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $trainer->email }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $trainer->organization?->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $trainer->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $trainer->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('trainers.show', $trainer) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                                            <a href="{{ route('trainers.edit', $trainer) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                            <form method="POST" action="{{ route('trainers.status', $trainer) }}" onsubmit="return confirm('Change this trainer status?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-xl {{ $trainer->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }} px-3 py-2 text-sm font-semibold transition">
                                                    {{ $trainer->is_active ? 'Deactivate' : 'Reactivate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">No trainers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($trainers->hasPages())
                <div class="mt-8">
                    {{ $trainers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
