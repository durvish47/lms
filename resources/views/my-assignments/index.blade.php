<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">My Assignments</h2>
            <p class="mt-1 text-sm text-slate-500">Track assigned work, submission status, grades, and deadlines.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search assignments" class="rounded-xl border-slate-300">
                <select name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="submitted" @selected(request('status') === 'submitted')>Submitted</option>
                    <option value="reviewed" @selected(request('status') === 'reviewed')>Reviewed</option>
                    <option value="overdue" @selected(request('status') === 'overdue')>Overdue</option>
                </select>
                <div class="flex gap-2">
                    <button class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('my-assignments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Assignment</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topic / Trainer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Marks</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($assignments as $assignment)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $assignment->title }}</div>
                                    <div class="mt-1 text-sm text-slate-500">{{ $assignment->portal_due_status }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    <div>{{ $assignment->topic?->title ?? '-' }}</div>
                                    <div class="text-slate-500">{{ $assignment->creator?->name ?? 'System' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->portal_due_status }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $assignment->portal_status === 'reviewed' ? 'bg-emerald-100 text-emerald-700' : ($assignment->portal_status === 'submitted' ? 'bg-blue-100 text-blue-700' : ($assignment->portal_status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700')) }}">
                                        {{ ucfirst($assignment->portal_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->portal_mark_display }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2 justify-end">
                                        <a href="{{ route('my-assignments.show', $assignment) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">View</a>
                                        @if($assignment->portal_status !== 'reviewed')
                                            <a href="{{ route('my-assignments.create', $assignment) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">{{ $assignment->portal_submission ? 'Resubmit' : 'Submit' }}</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-sm text-slate-500">No assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($assignments->hasPages())
                <div class="mt-8">{{ $assignments->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
