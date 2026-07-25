<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $chapter->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Chapter details and content status.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('chapters.edit', $chapter) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('chapters.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $chapter->topic?->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Chapter Order</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $chapter->sort_order }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $chapter->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $chapter->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </dd>
                    </div>
                </dl>

                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $chapter->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Chapters in This Topic</h3>
                        <p class="mt-1 text-sm text-slate-500">Use the edit screen to change order, or review the current sequence here.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $topicChapters->count() }} total</span>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($topicChapters as $item)
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 {{ $item->id === $chapter->id ? 'ring-2 ring-indigo-200' : '' }}">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->description, 80) ?: 'No description provided.' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ $item->sort_order }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No chapters in this topic yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Modules in This Chapter</h3>
                <div class="mt-4 space-y-3">
                    @forelse($chapter->modules as $module)
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $module->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($module->content, 80) ?: 'No content provided.' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ $module->sort_order }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No modules in this chapter yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('chapters.publish', $chapter) }}" onsubmit="return confirm('Change this chapter publication status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $chapter->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $chapter->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $chapter->is_published ? 'Unpublish Chapter' : 'Publish Chapter' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
