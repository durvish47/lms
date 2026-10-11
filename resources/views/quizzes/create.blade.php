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
                <form
                    method="POST"
                    action="{{ route('quizzes.store') }}"
                    class="space-y-6"
                    x-data="quizFormState(@js($chapterOptionsByTopic), @js($selectedTopicId), @js($selectedChapterId))"
                    x-init="init()"
                >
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
                            <x-searchable-single-select
                                name="topic_id"
                                label="Topic"
                                placeholder="Select Topic"
                                change-event="quiz-topic-changed"
                                :selected="old('topic_id', $selectedTopicId)"
                                :options="$topics->map(fn ($topic) => [
                                    'value' => $topic->id,
                                    'label' => $topic->title,
                                    'meta' => array_filter([
                                        'Created by: ' . ($topic->creator?->name ?? 'System'),
                                        'Scope: ' . ($topic->organization_id ? 'Tenant' : 'Global'),
                                        $topic->organization?->name ? 'Tenant: ' . $topic->organization->name : null,
                                    ]),
                                ])"
                            />
                        </div>

                        <div class="space-y-2">
                            <x-searchable-single-select
                                name="chapter_id"
                                label="Chapter"
                                placeholder="Choose a chapter for the topic"
                                options-event="quiz-chapter-options-changed"
                                :selected="old('chapter_id', $selectedChapterId)"
                                :options="$initialChapterOptions"
                            />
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
