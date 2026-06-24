<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Chapter
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('chapters.store') }}">
                @csrf

                <div class="mb-4">
                    <label>Topic</label>

                    <select
                        name="topic_id"
                        class="border rounded w-full p-2"
                        required
                    >
                        @foreach($topics as $topic)

                            <option value="{{ $topic->id }}">
                                {{ $topic->title }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label>Title</label>

                    <input
                        type="text"
                        name="title"
                        class="border rounded w-full p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        class="border rounded w-full p-2"
                    ></textarea>
                </div>

                <div class="mb-4">
                    <label>Sort Order</label>

                    <input
                        type="number"
                        name="sort_order"
                        value="1"
                        class="border rounded w-full p-2"
                    >
                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Save Chapter
                </button>

            </form>

        </div>
    </div>
</x-app-layout>