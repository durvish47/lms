<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $learner->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Learner profile, organization, and enrollment snapshot.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('learners.edit', $learner) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('learners.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Email</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $learner->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Organization</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $learner->organization?->name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $learner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $learner->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('learners.status', $learner) }}" onsubmit="return confirm('Change this learner status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $learner->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $learner->is_active ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $learner->is_active ? 'Deactivate Learner' : 'Reactivate Learner' }}
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Enrollments</h3>
                <div class="mt-4 space-y-3">
                    @forelse($learner->enrollments as $enrollment)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            {{ $enrollment->topic?->title ?? 'Topic' }} - {{ ucfirst($enrollment->status) }}
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No enrollments found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
