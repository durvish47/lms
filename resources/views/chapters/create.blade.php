<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Chapter</h2>
            <p class="page-subtitle">Add a new chapter under an existing topic.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('chapters.store') }}" class="page-card space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="topic_id">Topic</label>
                    <select id="topic_id" name="topic_id" required>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}" @selected(old('topic_id') == $topic->id)>{{ $topic->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="title">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="sort_order">Sort Order</label>
                        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 1) }}" min="1">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('chapters.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Chapter</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
