<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Chapters</h2>
                <p class="mt-1 text-sm text-slate-500">Organize topics into chapters and manage publish state.</p>
            </div>

            <a href="{{ route('chapters.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Chapter</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4">
                <label for="chapters-search" class="sr-only">Search chapters</label>
                <input id="chapters-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search chapters" class="rounded-xl border-slate-300">
                <label for="chapters-topic" class="sr-only">Topic</label>
                <select id="chapters-topic" name="topic_id" class="rounded-xl border-slate-300">
                    <option value="">All Topics</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic->id }}" @selected((string) request('topic_id') === (string) $topic->id)>{{ $topic->title }}</option>
                    @endforeach
                </select>
                <label for="chapters-published" class="sr-only">Publication state</label>
                <select id="chapters-published" name="published" class="rounded-xl border-slate-300">
                    <option value="">All Publication States</option>
                    <option value="published" @selected(request('published') === 'published')>Published</option>
                    <option value="draft" @selected(request('published') === 'draft')>Draft</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('chapters.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($chapters as $chapter)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-500">{{ $chapter->topic?->title }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ $chapter->title }}</h3>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $chapter->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $chapter->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $chapter->description ?: 'No description available.' }}</p>

                        <div class="mt-4 text-sm text-slate-600">
                            Sort Order: <span class="font-semibold text-slate-900">{{ $chapter->sort_order }}</span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('chapters.show', $chapter) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            <a href="{{ route('chapters.edit', $chapter) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                            <form method="POST" action="{{ route('chapters.publish', $chapter) }}" onsubmit="return confirm('Change this chapter publication status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $chapter->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-3 py-2 text-sm font-semibold shadow-sm transition {{ $chapter->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                    {{ $chapter->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No chapters found.</p>
                    </div>
                @endforelse
            </div>

            @if($chapters->hasPages())
                <div class="mt-8">
                    {{ $chapters->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
