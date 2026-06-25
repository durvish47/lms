<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Chapter</h2>
            <p class="text-sm text-slate-500">Update the chapter title, topic, and ordering.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('chapters.update', $chapter) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="topic_id" class="text-sm font-medium text-slate-700">Topic</label>
                        <select id="topic_id" name="topic_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                            @foreach($topics as $topic)
                                <option value="{{ $topic->id }}" @selected(old('topic_id', $chapter->topic_id) == $topic->id)>{{ $topic->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="title" class="text-sm font-medium text-slate-700">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $chapter->title) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="5" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('description', $chapter->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="sort_order" class="text-sm font-medium text-slate-700">Sort Order</label>
                        <input id="sort_order" type="number" name="sort_order" min="1" value="{{ old('sort_order', $chapter->sort_order) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('chapters.show', $chapter) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Chapter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
