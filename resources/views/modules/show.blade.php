<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $module->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Module management and publication controls.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('modules.edit', $module) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                <a href="{{ route('modules.learn', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Open Lesson</a>
                <a href="{{ route('modules.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $module->chapter?->topic?->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Chapter</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $module->chapter?->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Type</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ strtoupper($module->content_type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $module->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $module->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Module Order</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $module->sort_order }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Content URL</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900 break-all">{{ $module->content_url ?: 'Not provided' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-semibold text-slate-700">Content</p>
                    @php($moduleContent = trim((string) $module->content))
                    <div class="module-content mt-3">
                        @if($moduleContent === '')
                            <p>No content provided.</p>
                        @elseif($moduleContent === strip_tags($moduleContent))
                            {!! nl2br(e($moduleContent)) !!}
                        @else
                            {!! $moduleContent !!}
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Modules in This Chapter</h3>
                        <p class="mt-1 text-sm text-slate-500">Ordered by module sequence inside the current chapter.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $chapterModules->count() }} total</span>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($chapterModules as $item)
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 {{ $item->id === $module->id ? 'ring-2 ring-indigo-200' : '' }}">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags((string) $item->content), 80) ?: 'No content provided.' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ $item->sort_order }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No modules in this chapter yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('modules.publish', $module) }}" onsubmit="return confirm('Change this module publication status?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $module->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $module->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                        {{ $module->is_published ? 'Unpublish Module' : 'Publish Module' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
