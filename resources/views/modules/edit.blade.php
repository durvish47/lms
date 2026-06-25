<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Module</h2>
            <p class="text-sm text-slate-500">Update the lesson content and chapter placement.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('modules.update', $module) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="chapter_id" class="text-sm font-medium text-slate-700">Chapter</label>
                            <select id="chapter_id" name="chapter_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}" @selected(old('chapter_id', $module->chapter_id) == $chapter->id)>{{ $chapter->topic?->title }} → {{ $chapter->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="sort_order" class="text-sm font-medium text-slate-700">Sort Order</label>
                            <input id="sort_order" type="number" name="sort_order" min="1" value="{{ old('sort_order', $module->sort_order) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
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

                    <div class="space-y-2">
                        <label for="content" class="text-sm font-medium text-slate-700">Content</label>
                        <textarea id="content" name="content" rows="10" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('content', $module->content) }}</textarea>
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
