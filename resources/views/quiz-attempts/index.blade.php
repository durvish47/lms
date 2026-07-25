<x-app-layout>

    <x-slot name="header">

        <div class="flex justify-between items-center">

            <div>

                <h2 class="page-title">
                    Available Quizzes
                </h2>

                <p class="page-subtitle">
                    Select a quiz and start learning
                </p>

            </div>

        </div>

    </x-slot>

    <div class="space-y-6">

        <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
            <label for="quiz-attempts-search" class="sr-only">Search quizzes</label>
            <input id="quiz-attempts-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search quizzes, topics, or chapters" class="rounded-xl border-slate-300 md:col-span-2">
            <div class="flex gap-2 md:col-span-1">
                <button type="submit" class="btn-primary">Search</button>
                <a href="{{ route('my-quizzes.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($quizzes as $quiz)

                <div class="page-card">

                    <h3 class="text-xl font-bold mb-3">
                        {{ $quiz->title }}
                    </h3>

                    <p class="text-slate-600 mb-4">
                        {{ $quiz->description }}
                    </p>

                    <div class="space-y-2 text-sm">

                        <div>
                            <strong>Topic:</strong>
                            {{ $quiz->topic?->title ?? '-' }}
                        </div>

                        <div>
                            <strong>Chapter:</strong>
                            {{ $quiz->chapter?->title ?? '-' }}
                        </div>

                        <div>
                            <strong>Pass Mark:</strong>
                            {{ $quiz->passing_percentage }}%
                        </div>

                        <div>
                            <strong>Attempts:</strong>
                            {{ $quiz->max_attempts }}
                        </div>

                    </div>

                    <div class="mt-6">

                        <a
                            href="{{ route('quizzes.start', $quiz) }}"
                            class="btn-primary">

                            Start Quiz

                        </a>

                    </div>

                </div>

            @empty

                <div class="page-card col-span-3 text-center">

                    No quizzes available

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
