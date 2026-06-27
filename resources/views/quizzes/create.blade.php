<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Quiz</h2>
            <p class="page-subtitle">Create a new quiz and configure its settings.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="page-card space-y-6">
                <form method="POST" action="{{ route('quizzes.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="md:col-span-2 space-y-2">
                            <label for="title">Quiz Title</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}">
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="space-y-2">
                            <label for="topic_id">Topic</label>
                            <select id="topic_id" name="topic_id">
                                <option value="">Select Topic</option>
                                @foreach($topics as $topic)
                                    <option value="{{ $topic->id }}" @selected(old('topic_id') == $topic->id)>{{ $topic->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="chapter_id">Chapter</label>
                            <select id="chapter_id" name="chapter_id">
                                <option value="">Select Chapter</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}" @selected(old('chapter_id') == $chapter->id)>{{ $chapter->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="time_limit_minutes">Time Limit (Minutes)</label>
                            <input id="time_limit_minutes" type="number" name="time_limit_minutes" value="{{ old('time_limit_minutes', 30) }}">
                        </div>

                        <div class="space-y-2">
                            <label for="passing_percentage">Passing Percentage</label>
                            <input id="passing_percentage" type="number" name="passing_percentage" value="{{ old('passing_percentage', 40) }}">
                        </div>

                        <div class="space-y-2">
                            <label for="max_attempts">Maximum Attempts</label>
                            <input id="max_attempts" type="number" name="max_attempts" value="{{ old('max_attempts', 3) }}">
                        </div>

                        <div class="flex items-center gap-3 pt-7">
                            <input id="is_published" type="checkbox" name="is_published" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('is_published'))>
                            <label for="is_published" class="text-sm font-medium text-slate-700">Publish Immediately</label>
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-end gap-3">
                        <a href="{{ route('quizzes.index') }}" class="btn-secondary">Cancel</a>
                        <button type="submit" class="btn-primary">Create Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
