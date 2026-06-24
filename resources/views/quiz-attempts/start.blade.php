<x-app-layout>

    <x-slot name="header">

        <div>

            <h2 class="page-title">
                {{ $quiz->title }}
            </h2>

            <p class="page-subtitle">
                Answer all questions and submit
            </p>

        </div>

    </x-slot>

    <form
        method="POST"
        action="{{ route('quizzes.submit', $quiz) }}">

        @csrf

        <div class="space-y-6">

            @foreach($quiz->questions as $index => $question)

                <div class="page-card">

                    <div class="mb-4">

                        <h3 class="font-bold text-lg">

                            Question {{ $index + 1 }}

                        </h3>

                        <p class="mt-2">

                            {{ $question->question_text }}

                        </p>

                    </div>

                    @if($question->question_type === 'fill_blank')

                        <input
                            type="text"
                            name="question_{{ $question->id }}"
                            class="w-full">

                    @else

                        <div class="space-y-3">

                            @foreach($question->options as $option)

                                <label
                                    class="flex items-center gap-3">

                                    <input
                                        type="radio"
                                        name="question_{{ $question->id }}"
                                        value="{{ $option->id }}">

                                    <span>
                                        {{ $option->option_text }}
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    @endif

                </div>

            @endforeach

            <div class="page-card">

                <button
                    type="submit"
                    class="btn-success">

                    Submit Quiz

                </button>

            </div>

        </div>

    </form>

</x-app-layout>