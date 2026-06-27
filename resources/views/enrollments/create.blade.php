<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Enrollment</h2>
            <p class="page-subtitle">Enroll a learner into a topic.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('enrollments.store') }}" class="page-card space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="user_id">Learner</label>
                    <select id="user_id" name="user_id" required>
                        @foreach($learners as $learner)
                            <option value="{{ $learner->id }}" @selected(old('user_id') == $learner->id)>{{ $learner->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="topic_id">Topic</label>
                    <select id="topic_id" name="topic_id" required>
                        @foreach($topics as $topic)
                            <option value="{{ $topic->id }}" @selected(old('topic_id') == $topic->id)>{{ $topic->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('enrollments.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Enroll Learner</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
