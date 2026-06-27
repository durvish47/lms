<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Organization Admins</h2>
                <p class="mt-1 text-sm text-slate-500">Manage admin accounts assigned to organizations.</p>
            </div>

            <a href="{{ route('organization-admins.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Admin</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <label for="admins-search" class="sr-only">Search admins</label>
                <input id="admins-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search admins" class="rounded-xl border-slate-300">
                <label for="admins-status" class="sr-only">Admin status</label>
                <select id="admins-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                @if(auth()->user()->isSuperAdmin())
                    <label for="admins-organization" class="sr-only">Organization</label>
                    <select id="admins-organization" name="organization_id" class="rounded-xl border-slate-300">
                        <option value="">All Organizations</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>{{ $organization->name }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="flex gap-2 {{ auth()->user()->isSuperAdmin() ? '' : 'md:col-span-2' }}">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('organization-admins.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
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
                            @forelse($admins as $admin)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $admin->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $admin->email }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $admin->organization?->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $admin->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('organization-admins.show', $admin) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                                            <a href="{{ route('organization-admins.edit', $admin) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                            <form method="POST" action="{{ route('organization-admins.status', $admin) }}" onsubmit="return confirm('Change this admin status?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-xl {{ $admin->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }} px-3 py-2 text-sm font-semibold transition">
                                                    {{ $admin->is_active ? 'Deactivate' : 'Reactivate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">No admins found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($admins->hasPages())
                <div class="mt-8">
                    {{ $admins->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
