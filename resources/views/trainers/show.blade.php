<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $trainer->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Trainer profile and status.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('trainers.edit', $trainer) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('trainers.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Email</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $trainer->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Organization</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $trainer->organization?->name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $trainer->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $trainer->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('trainers.status', $trainer) }}" onsubmit="return confirm('Change this trainer status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $trainer->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $trainer->is_active ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $trainer->is_active ? 'Deactivate Trainer' : 'Reactivate Trainer' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
