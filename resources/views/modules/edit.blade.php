<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Module</h2>
            <p class="text-sm text-slate-500">Update the lesson content and chapter placement.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form
                    method="POST"
                    action="{{ route('modules.update', $module) }}"
                    class="space-y-6"
                    x-data="moduleFormState(
                        @js(old('chapter_id', $module->chapter_id)),
                        @js($chapterModules->map(fn ($item) => [
                            'id' => $item->id,
                            'title' => $item->title,
                            'excerpt' => \Illuminate\Support\Str::limit(strip_tags((string) $item->content), 80) ?: 'No content provided.',
                            'sort_order' => $item->sort_order,
                            'is_current' => $item->id === $module->id,
                        ])->values()->all()),
                        @js($chapterModuleMap),
                        @js($positionOptions),
                        @js(old('sort_order', $module->sort_order)),
                        @js($module->id)
                    )"
                    x-init="init()"
                >
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2 md:col-span-2">
                            <x-searchable-single-select
                                name="chapter_id"
                                label="Chapter"
                                placeholder="Search and select a chapter"
                                change-event="module-chapter-changed"
                                :selected="old('chapter_id', $module->chapter_id)"
                                :options="$chapters->map(fn ($chapter) => [
                                    'value' => $chapter->id,
                                    'label' => $chapter->title,
                                    'meta' => array_filter([
                                        'Topic: ' . ($chapter->topic?->title ?? 'Unknown'),
                                        'Created by: ' . ($chapter->topic?->creator?->name ?? 'System'),
                                        'Scope: ' . ($chapter->topic?->organization_id ? 'Tenant' : 'Global'),
                                        $chapter->topic?->organization?->name ? 'Tenant: ' . $chapter->topic->organization->name : null,
                                    ]),
                                ])"
                            />
                            <p class="text-xs text-slate-500">Tip: search by chapter title, topic, creator, or tenant name.</p>
                        </div>

                        <div class="space-y-2">
                            <label for="sort_order" class="text-sm font-medium text-slate-700">Module Order</label>
                            <select id="sort_order" name="sort_order" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" x-model="selectedSortOrder">
                                <template x-for="position in positionOptions" :key="position">
                                    <option :value="position" x-text="`Position ${position}`"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="title" class="text-sm font-medium text-slate-700">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $module->title) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="content_type" class="text-sm font-medium text-slate-700">Content Type</label>
                            <select id="content_type" name="content_type" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                                @foreach(['text' => 'Text Lesson', 'video' => 'Video Lesson', 'pdf' => 'PDF Resource', 'audio' => 'Audio Lesson', 'link' => 'External Resource'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('content_type', $module->content_type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="content_url" class="text-sm font-medium text-slate-700">Content URL</label>
                            <input id="content_url" type="text" name="content_url" value="{{ old('content_url', $module->content_url) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                        </div>
                    </div>

                    <x-rich-text-editor name="content" label="Content" :value="old('content', $module->content)" placeholder="Write the lesson content here..." />

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-semibold text-slate-900">Current Chapter Modules</h3>
                            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500" x-text="`${chapterModules.length} existing`"></span>
                        </div>

                        <div class="mt-4 space-y-3">
                            <template x-if="chapterModules.length">
                                <div class="space-y-3">
                                    <template x-for="item in chapterModules" :key="item.id">
                                        <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white px-4 py-3" :class="currentModuleId === item.id ? 'ring-2 ring-indigo-200' : ''">
                                            <div>
                                                <p class="text-sm font-semibold text-slate-900" x-text="item.title"></p>
                                                <p class="mt-1 text-xs text-slate-500" x-text="item.excerpt"></p>
                                            </div>
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700" x-text="`#${item.sort_order}`"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <p x-cloak x-show="chapterModules.length === 0" class="text-sm text-slate-500">This chapter does not have modules yet.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('modules.show', $module) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Module</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
