<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Quiz</h2>
            <p class="text-sm text-slate-500">Update quiz scope, limits, and publication state.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('quizzes.update', $quiz) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="title" class="text-sm font-medium text-slate-700">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $quiz->title) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="5" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('description', $quiz->description) }}</textarea>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label for="topic_id" class="text-sm font-medium text-slate-700">Topic</label>
                            <select id="topic_id" name="topic_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                                <option value="">No Topic</option>
                                @foreach($topics as $topic)
                                    <option value="{{ $topic->id }}" @selected(old('topic_id', $quiz->topic_id) == $topic->id)>{{ $topic->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="chapter_id" class="text-sm font-medium text-slate-700">Chapter</label>
                            <select id="chapter_id" name="chapter_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                                <option value="">No Chapter</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}" @selected(old('chapter_id', $quiz->chapter_id) == $chapter->id)>{{ $chapter->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="time_limit_minutes" class="text-sm font-medium text-slate-700">Time Limit (Minutes)</label>
                            <input id="time_limit_minutes" type="number" name="time_limit_minutes" min="0" value="{{ old('time_limit_minutes', $quiz->time_limit_minutes) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                        </div>

                        <div class="space-y-2">
                            <label for="passing_percentage" class="text-sm font-medium text-slate-700">Passing Percentage</label>
                            <input id="passing_percentage" type="number" name="passing_percentage" min="0" max="100" value="{{ old('passing_percentage', $quiz->passing_percentage) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                        </div>

                        <div class="space-y-2">
                            <label for="max_attempts" class="text-sm font-medium text-slate-700">Maximum Attempts</label>
                            <input id="max_attempts" type="number" name="max_attempts" min="1" value="{{ old('max_attempts', $quiz->max_attempts) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                        </div>

                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('is_published', $quiz->is_published))>
                            <span class="text-sm font-medium text-slate-700">Publish immediately</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('quizzes.show', $quiz) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
