<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Learning Module</h2>
            <p class="page-subtitle">Add lesson content, media links, and module order.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form
                method="POST"
                action="{{ route('modules.store') }}"
                class="page-card space-y-6"
                x-data="moduleFormState(
                    @js($selectedChapterId),
                    @js($chapterModules->map(fn ($item) => [
                        'id' => $item->id,
                        'title' => $item->title,
                        'excerpt' => \Illuminate\Support\Str::limit(strip_tags((string) $item->content), 80) ?: 'No content provided.',
                        'sort_order' => $item->sort_order,
                        'is_current' => false,
                    ])->values()->all()),
                    @js($chapterModuleMap),
                    @js($positionOptions),
                    @js(old('sort_order', $positionOptions[0] ?? 1))
                )"
                x-init="init()"
            >
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2 md:col-span-2">
                        <x-searchable-single-select
                            name="chapter_id"
                            label="Chapter"
                            placeholder="Search and select a chapter"
                            change-event="module-chapter-changed"
                            :selected="old('chapter_id', $selectedChapterId)"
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
                        <label for="sort_order">Module Order</label>
                        <select id="sort_order" name="sort_order" x-model="selectedSortOrder">
                            <template x-for="position in positionOptions" :key="position">
                                <option :value="position" x-text="`Position ${position}`"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="title">Module Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Example: Introduction to Spoken English" required>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="content_type">Content Type</label>
                        <select id="content_type" name="content_type">
                            <option value="text" @selected(old('content_type') === 'text')>Text Lesson</option>
                            <option value="video" @selected(old('content_type') === 'video')>Video Lesson</option>
                            <option value="pdf" @selected(old('content_type') === 'pdf')>PDF Resource</option>
                            <option value="audio" @selected(old('content_type') === 'audio')>Audio Lesson</option>
                            <option value="link" @selected(old('content_type') === 'link')>External Resource</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="content_url">Content URL</label>
                        <input id="content_url" type="text" name="content_url" value="{{ old('content_url') }}" placeholder="YouTube, PDF, Audio or External Link">
                    </div>
                </div>

                <x-rich-text-editor name="content" label="Content" :value="old('content')" placeholder="Write the lesson content here..." />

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

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('modules.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Module</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
