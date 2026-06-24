<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-3xl font-bold text-slate-900">
                Create Learning Module
            </h2>

            <p class="text-slate-500 mt-1">
                Create lessons, videos, PDFs, audio resources and learning materials.
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto">

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">

                <form
                    method="POST"
                    action="{{ route('modules.store') }}"
                    class="space-y-8">

                    @csrf

                    <div>

                        <h3 class="text-lg font-semibold text-slate-900 mb-4">
                            Module Information
                        </h3>

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Chapter
                                </label>

                                <select
                                    name="chapter_id"
                                    class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>

                                    @foreach($chapters as $chapter)

                                        <option value="{{ $chapter->id }}">
                                            {{ $chapter->topic->title }}
                                            →
                                            {{ $chapter->title }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Sort Order
                                </label>

                                <input
                                    type="number"
                                    name="sort_order"
                                    value="1"
                                    min="1"
                                    class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>

                        </div>

                        <div class="mt-6">

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Module Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                placeholder="Example: Introduction to Spoken English"
                                class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>

                        </div>

                    </div>

                    <div class="border-t pt-8">

                        <h3 class="text-lg font-semibold text-slate-900 mb-4">
                            Content Settings
                        </h3>

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Content Type
                                </label>

                                <select
                                    name="content_type"
                                    class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                                    <option value="text">
                                        📄 Text Lesson
                                    </option>

                                    <option value="video">
                                        🎥 Video Lesson
                                    </option>

                                    <option value="pdf">
                                        📕 PDF Resource
                                    </option>

                                    <option value="audio">
                                        🎧 Audio Lesson
                                    </option>

                                    <option value="link">
                                        🔗 External Resource
                                    </option>

                                </select>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Content URL
                                </label>

                                <input
                                    type="text"
                                    name="content_url"
                                    placeholder="YouTube, PDF, Audio or External Link"
                                    class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            </div>

                        </div>

                    </div>

                    <div class="border-t pt-8">

                        <h3 class="text-lg font-semibold text-slate-900 mb-4">
                            Learning Content
                        </h3>

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Content
                        </label>

                        <textarea
                            name="content"
                            rows="14"
                            placeholder="Write the lesson content here..."
                            class="w-full border border-slate-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>

                    </div>

                    <div class="border-t pt-6">

                        <div class="flex justify-end gap-4">

                            <a
                                href="{{ route('modules.index') }}"
                                class="px-6 py-3 border border-slate-300 rounded-xl font-medium text-slate-700 hover:bg-slate-50">

                                Cancel

                            </a>

                            <button
                                type="submit"
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 transition">

                                Save Module

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>