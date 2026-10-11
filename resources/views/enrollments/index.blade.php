<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Enrollments</h2>
                <p class="mt-1 text-sm text-slate-500">Review learner enrollments and their status.</p>
            </div>

            <a href="{{ route('enrollments.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Enrollment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <label for="enrollments-search" class="sr-only">Search enrollments</label>
                <input id="enrollments-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search enrollments" class="rounded-xl border-slate-300">
                <label for="enrollments-status" class="sr-only">Enrollment status</label>
                <select id="enrollments-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="dropped" @selected(request('status') === 'dropped')>Dropped</option>
                    <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                </select>
                <x-searchable-multi-select
                    name="topic_ids"
                    label="Topics"
                    placeholder="Select topics"
                    :options="$topics->map(fn ($topic) => ['value' => $topic->id, 'label' => $topic->title])"
                    :selected="request()->collect('topic_ids')->map(fn ($id) => (string) $id)->all()"
                />
                <div class="flex gap-2 md:col-span-4">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('enrollments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Learner</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topic</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Type</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($enrollments as $enrollment)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $enrollment->user?->name }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $enrollment->topic?->title }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ ucfirst($enrollment->enrollment_type) }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ ucfirst($enrollment->status) }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('enrollments.show', $enrollment) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                                            <a href="{{ route('enrollments.edit', $enrollment) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">No enrollments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($enrollments->hasPages())
                <div class="mt-8">
                    {{ $enrollments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
