<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Topics</h2>
                <p class="mt-1 text-sm text-slate-500">Manage learning topics and their publication state.</p>
            </div>

            <a href="{{ route('topics.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Topic</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <label for="topics-search" class="sr-only">Search topics</label>
                <input id="topics-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search topics" class="rounded-xl border-slate-300">
                <label for="topics-published" class="sr-only">Publication state</label>
                <select id="topics-published" name="published" class="rounded-xl border-slate-300">
                    <option value="">All Publication States</option>
                    <option value="published" @selected(request('published') === 'published')>Published</option>
                    <option value="draft" @selected(request('published') === 'draft')>Draft</option>
                </select>
                <label for="topics-self-enrollment" class="sr-only">Self enrollment</label>
                <select id="topics-self-enrollment" name="self_enrollment" class="rounded-xl border-slate-300">
                    <option value="">All Self Enrollment States</option>
                    <option value="enabled" @selected(request('self_enrollment') === 'enabled')>Enabled</option>
                    <option value="disabled" @selected(request('self_enrollment') === 'disabled')>Disabled</option>
                </select>
                @if(auth()->user()->isSuperAdmin())
                    <x-searchable-multi-select
                        name="organization_ids"
                        label="Organizations"
                        placeholder="Select organizations"
                        :options="$organizations->map(fn ($organization) => ['value' => $organization->id, 'label' => $organization->name])"
                        :selected="request()->collect('organization_ids')->map(fn ($id) => (string) $id)->all()"
                    />
                @endif
                <div class="flex gap-2 {{ auth()->user()->isSuperAdmin() ? '' : 'md:col-span-2' }}">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('topics.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($topics as $topic)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $topic->title }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $topic->organization?->name ?? 'Global' }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $topic->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $topic->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $topic->description ?: 'No description available.' }}</p>

                        @php($canManageTopic = auth()->user()->isSuperAdmin() || $topic->organization_id === auth()->user()->organization_id)
                        @php($publishBlockingReasons = $topic->publishBlockingReasons())

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('topics.show', $topic) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            @if($canManageTopic)
                                <a href="{{ route('topics.edit', $topic) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                                @if($topic->is_published || $publishBlockingReasons->isEmpty())
                                    <form method="POST" action="{{ route('topics.publish', $topic) }}" onsubmit="return confirm('Change this topic publication status?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $topic->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-3 py-2 text-sm font-semibold shadow-sm transition {{ $topic->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                            {{ $topic->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                @else
                                    <div class="space-y-2">
                                        <button type="button" disabled class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-400">
                                            Publish
                                        </button>
                                        <p class="text-xs text-slate-500">Need: {{ $publishBlockingReasons->join(', ') }}</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No topics found.</p>
                    </div>
                @endforelse
            </div>

            @if($topics->hasPages())
                <div class="mt-8">
                    {{ $topics->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
