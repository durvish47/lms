<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Organization Approvals</h2>
                <p class="mt-1 text-sm text-slate-500">Review pending organization requests and decide whether they should go live.</p>
            </div>
            <a href="{{ route('organizations.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">View All Organizations</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-3">
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Pending Requests</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $pendingOrganizations->total() }}</div>
                </div>
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Active Organizations</div>
                    <div class="mt-2 text-3xl font-semibold text-emerald-600">{{ $activeCount }}</div>
                </div>
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Inactive Organizations</div>
                    <div class="mt-2 text-3xl font-semibold text-amber-600">{{ $inactiveCount }}</div>
                </div>
            </section>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-slate-900">Pending Approvals</h3>
                    <p class="mt-1 text-sm text-slate-500">These organizations are waiting for super-admin review.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Organization</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Contact</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Submitted</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($pendingOrganizations as $organization)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">{{ $organization->name }}</div>
                                        <div class="mt-1 text-sm text-slate-500">{{ $organization->email ?: 'No organization email provided' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        <div>{{ $organization->contact_name ?: 'Not provided' }}</div>
                                        <div class="mt-1 text-slate-500">{{ $organization->contact_email ?: 'Not provided' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">{{ optional($organization->created_at)->format('d M Y, h:i A') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold text-cyan-700">
                                            Pending
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('organization-approvals.approve', $organization) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-500">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('organization-approvals.reject', $organization) }}" onsubmit="return confirm('Reject this organization request?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-xl border border-red-300 bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @if($organization->description)
                                    <tr class="bg-slate-50/80">
                                        <td colspan="5" class="px-6 py-4 text-sm text-slate-600">
                                            <span class="font-medium text-slate-900">Request note:</span> {{ $organization->description }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center text-sm text-slate-500">
                                        There are no pending organization approvals right now.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($pendingOrganizations->hasPages())
                <div>
                    {{ $pendingOrganizations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
