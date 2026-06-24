<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Create Quiz
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Create a new quiz and configure its settings.
                </p>
            </div>

            <a
                href="{{ route('quizzes.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">

                Back

            </a>

        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-6xl mx-auto">

            <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

                <div class="p-6 border-b">

                    <h3 class="text-lg font-semibold">
                        Quiz Information
                    </h3>

                </div>

                <form
                    method="POST"
                    action="{{ route('quizzes.store') }}"
                    class="p-6">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium mb-2">
                                Quiz Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

                        </div>

                        <div class="md:col-span-2">

                            <label class="block text-sm font-medium mb-2">
                                Description
                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Topic
                            </label>

                            <select
                                name="topic_id"
                                class="w-full rounded-xl border-gray-300 shadow-sm">

                                <option value="">
                                    Select Topic
                                </option>

                                @foreach($topics as $topic)

                                    <option value="{{ $topic->id }}">
                                        {{ $topic->title }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Chapter
                            </label>

                            <select
                                name="chapter_id"
                                class="w-full rounded-xl border-gray-300 shadow-sm">

                                <option value="">
                                    Select Chapter
                                </option>

                                @foreach($chapters as $chapter)

                                    <option value="{{ $chapter->id }}">
                                        {{ $chapter->title }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Time Limit (Minutes)
                            </label>

                            <input
                                type="number"
                                name="time_limit_minutes"
                                value="30"
                                class="w-full rounded-xl border-gray-300 shadow-sm">

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Passing Percentage
                            </label>

                            <input
                                type="number"
                                name="passing_percentage"
                                value="40"
                                class="w-full rounded-xl border-gray-300 shadow-sm">

                        </div>

                        <div>

                            <label class="block text-sm font-medium mb-2">
                                Maximum Attempts
                            </label>

                            <input
                                type="number"
                                name="max_attempts"
                                value="3"
                                class="w-full rounded-xl border-gray-300 shadow-sm">

                        </div>

                        <div class="flex items-center pt-8">

                            <input
                                type="checkbox"
                                name="is_published"
                                value="1"
                                class="rounded border-gray-300">

                            <span class="ml-3">
                                Publish Immediately
                            </span>

                        </div>

                    </div>

                    <div class="mt-8 flex justify-end gap-3">

                        <a
                            href="{{ route('quizzes.index') }}"
                            class="px-5 py-2 bg-gray-200 rounded-xl hover:bg-gray-300">

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">

                            Create Quiz

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>