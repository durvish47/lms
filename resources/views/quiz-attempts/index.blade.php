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

        @if(session('error'))

            <div class="bg-red-100 text-red-700 p-4 rounded-lg">
                {{ session('error') }}
            </div>

        @endif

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