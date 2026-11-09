<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Modules</h2>
                <p class="mt-1 text-sm text-slate-500">Manage learning modules and their publication state.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('content-imports.pdf.create') }}" class="inline-flex items-center justify-center rounded-xl border border-indigo-200 bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50">Import PDF Content</a>
                <a href="{{ route('modules.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Module</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <label for="modules-search" class="sr-only">Search modules</label>
                <input id="modules-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search modules" class="rounded-xl border-slate-300">
                <x-searchable-multi-select
                    name="topic_ids"
                    label="Topics"
                    placeholder="Select topics"
                    :options="$topics->map(fn ($topic) => ['value' => $topic->id, 'label' => $topic->title])"
                    :selected="request()->collect('topic_ids')->map(fn ($id) => (string) $id)->all()"
                />
                <x-searchable-multi-select
                    name="chapter_ids"
                    label="Chapters"
                    placeholder="Select chapters"
                    :options="$chapters->map(fn ($chapter) => ['value' => $chapter->id, 'label' => $chapter->title])"
                    :selected="request()->collect('chapter_ids')->map(fn ($id) => (string) $id)->all()"
                />
                <label for="modules-content-type" class="sr-only">Content type</label>
                <select id="modules-content-type" name="content_type" class="rounded-xl border-slate-300">
                    <option value="">All Content Types</option>
                    <option value="text" @selected(request('content_type') === 'text')>Text</option>
                    <option value="video" @selected(request('content_type') === 'video')>Video</option>
                    <option value="pdf" @selected(request('content_type') === 'pdf')>PDF</option>
                    <option value="audio" @selected(request('content_type') === 'audio')>Audio</option>
                    <option value="link" @selected(request('content_type') === 'link')>Link</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('modules.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
                <div class="md:col-span-5">
                    <label for="modules-published" class="sr-only">Publication state</label>
                    <select id="modules-published" name="published" class="rounded-xl border-slate-300">
                        <option value="">All Publication States</option>
                        <option value="published" @selected(request('published') === 'published')>Published</option>
                        <option value="draft" @selected(request('published') === 'draft')>Draft</option>
                    </select>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($modules as $module)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-500">{{ $module->chapter?->topic?->title }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ $module->title }}</h3>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $module->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $module->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-slate-500">{{ $module->chapter?->title }}</p>
                        @php($modulePreview = \Illuminate\Support\Str::limit((string) \Illuminate\Support\Str::of(strip_tags($module->content ?? ''))->squish(), 120))
                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $modulePreview ?: 'No content available.' }}</p>

                        <div class="mt-4 text-sm text-slate-600">
                            Module Order: <span class="font-semibold text-slate-900">{{ $module->sort_order }}</span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('modules.show', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            <a href="{{ route('modules.edit', $module) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                            <a href="{{ route('modules.learn', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-indigo-300 bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">Open</a>
                            <form method="POST" action="{{ route('modules.publish', $module) }}" onsubmit="return confirm('Change this module publication status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $module->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-3 py-2 text-sm font-semibold shadow-sm transition {{ $module->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                    {{ $module->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No modules found.</p>
                    </div>
                @endforelse
            </div>

            @if($modules->hasPages())
                <div class="mt-8">
                    {{ $modules->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
