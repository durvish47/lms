<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Enrollment Details</h2>
                <p class="mt-1 text-sm text-slate-500">Read-only enrollment details with status editing.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('enrollments.edit', $enrollment) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('enrollments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Learner</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $enrollment->user?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $enrollment->topic?->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Type</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst($enrollment->enrollment_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst($enrollment->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Enrolled By</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $enrollment->enrolledBy?->name ?? 'System' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
