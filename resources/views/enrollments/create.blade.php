<x-app-layout>
    <x-slot name="header">
        <h2>Create Enrollment</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('enrollments.store') }}">
                @csrf

                <div class="mb-4">
                    <label>Learner</label>

                    <select name="user_id" class="border w-full p-2">
                        @foreach($learners as $learner)
                            <option value="{{ $learner->id }}">
                                {{ $learner->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label>Topic</label>

                    <select name="topic_id" class="border w-full p-2">
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}">
                                {{ $topic->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Enroll Learner
                </button>

            </form>

        </div>
    </div>
</x-app-layout>