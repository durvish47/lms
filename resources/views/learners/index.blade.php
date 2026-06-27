<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Learners</h2>
                <p class="mt-1 text-sm text-slate-500">Manage learner accounts and their activation state.</p>
            </div>

            <a href="{{ route('learners.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Learner</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <label for="learners-search" class="sr-only">Search learners</label>
                <input id="learners-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search learners" class="rounded-xl border-slate-300">
                <label for="learners-status" class="sr-only">Learner status</label>
                <select id="learners-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <label for="learners-type" class="sr-only">Learner type</label>
                <select id="learners-type" name="user_type" class="rounded-xl border-slate-300">
                    <option value="">All Types</option>
                    <option value="organization" @selected(request('user_type') === 'organization')>Organization</option>
                    <option value="independent" @selected(request('user_type') === 'independent')>Independent</option>
                </select>
                @if(auth()->user()->isSuperAdmin())
                    <label for="learners-organization" class="sr-only">Organization</label>
                    <select id="learners-organization" name="organization_id" class="rounded-xl border-slate-300">
                        <option value="">All Organizations</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="flex gap-2 {{ auth()->user()->isSuperAdmin() ? '' : 'md:col-span-2' }}">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('learners.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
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
                            @forelse($learners as $learner)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $learner->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $learner->email }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $learner->organization?->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $learner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $learner->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('learners.show', $learner) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                                            <a href="{{ route('learners.edit', $learner) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                            <form method="POST" action="{{ route('learners.status', $learner) }}" onsubmit="return confirm('Change this learner status?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-xl {{ $learner->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }} px-3 py-2 text-sm font-semibold transition">
                                                    {{ $learner->is_active ? 'Deactivate' : 'Reactivate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">No learners found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($learners->hasPages())
                <div class="mt-8">
                    {{ $learners->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
