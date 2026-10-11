<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $organization->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Organization details and lifecycle controls.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('organizations.edit', $organization) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('organizations.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Slug</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $organization->slug }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $organization->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($organization->status === 'pending' ? 'bg-cyan-100 text-cyan-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($organization->status) }}
                            </span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Email</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $organization->email ?: 'Not provided' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Phone</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $organization->phone ?: 'Not provided' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Contact Person</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $organization->contact_name ?: 'Not provided' }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Contact Email</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $organization->contact_email ?: 'Not provided' }}</dd>
                    </div>

                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-slate-500">Description</dt>
                        <dd class="mt-1 text-base leading-7 text-slate-900">{{ $organization->description ?: 'No description provided.' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
