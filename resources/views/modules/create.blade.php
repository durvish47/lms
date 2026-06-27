<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Learning Module</h2>
            <p class="page-subtitle">Add lesson content, media links, and sort order.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('modules.store') }}" class="page-card space-y-6">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="chapter_id">Chapter</label>
                        <select id="chapter_id" name="chapter_id" required>
                            @foreach($chapters as $chapter)
                                <option value="{{ $chapter->id }}" @selected(old('chapter_id') == $chapter->id)>{{ $chapter->topic->title }} -> {{ $chapter->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="sort_order">Sort Order</label>
                        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 1) }}" min="1">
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

                <div class="space-y-2">
                    <label for="content">Content</label>
                    <textarea id="content" name="content" rows="14" placeholder="Write the lesson content here...">{{ old('content') }}</textarea>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('modules.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Module</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
