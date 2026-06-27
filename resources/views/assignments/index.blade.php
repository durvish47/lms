<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Assignments</h2>
                <p class="mt-1 text-sm text-slate-500">Manage draft and published assignments across topics and groups.</p>
            </div>
            <a href="{{ route('assignments.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Assignment</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <label for="assignments-search" class="sr-only">Search assignments</label>
                <input id="assignments-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search assignments" class="rounded-xl border-slate-300">
                <label for="assignments-status" class="sr-only">Assignment status</label>
                <select id="assignments-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                </select>
                @if(auth()->user()->isSuperAdmin())
                    <label for="assignments-topic" class="sr-only">Topic</label>
                    <select id="assignments-topic" name="topic_id" class="rounded-xl border-slate-300">
                        <option value="">All Topics</option>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}" @selected((string) request('topic_id') === (string) $topic->id)>{{ $topic->title }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('assignments.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Assignment</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topic</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Groups</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Submissions</th>
                            <th scope="col" class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($assignments as $assignment)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $assignment->title }}</div>
                                    <div class="mt-1 text-sm text-slate-500">{{ $assignment->creator?->name ?? 'System' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->topic?->title ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ optional($assignment->due_date)->format('d M Y, h:i A') ?? 'No due date' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $assignment->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->groups->count() }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $assignment->submissions_count }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2 justify-end">
                                        <a href="{{ route('assignments.show', $assignment) }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">View</a>
                                        <a href="{{ route('assignments.edit', $assignment) }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit</a>
                                        <form method="POST" action="{{ route('assignments.publish', $assignment) }}" onsubmit="return confirm('Change assignment publication status?');">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-xl px-3 py-2 text-sm font-semibold {{ $assignment->status === 'published' ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }}">
                                                {{ $assignment->status === 'published' ? 'Unpublish' : 'Publish' }}
                                            </button>
                                        </form>
                                        @if($assignment->submissions_count === 0)
                                            <form method="POST" action="{{ route('assignments.destroy', $assignment) }}" onsubmit="return confirm('Delete this assignment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-xl border border-red-300 bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">No assignments found.</td>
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
