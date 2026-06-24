<x-app-layout>

    <x-slot name="header">

        <div>

            <h2 class="page-title">
                Quiz Result
            </h2>

            <p class="page-subtitle">
                {{ $attempt->quiz->title }}
            </p>

        </div>

    </x-slot>

    <div class="space-y-6">

        <div class="grid md:grid-cols-4 gap-6">

            <div class="dashboard-card">

                <div class="text-sm text-slate-500">
                    Score
                </div>

                <div class="text-3xl font-bold">

                    {{ number_format($attempt->score_percentage, 2) }}%

                </div>

            </div>

            <div class="dashboard-card">

                <div class="text-sm text-slate-500">
                    Correct
                </div>

                <div class="text-3xl font-bold text-green-600">

                    {{ $attempt->correct_answers }}

                </div>

            </div>

            <div class="dashboard-card">

                <div class="text-sm text-slate-500">
                    Incorrect
                </div>

                <div class="text-3xl font-bold text-red-600">

                    {{ $attempt->incorrect_answers }}

                </div>

            </div>

            <div class="dashboard-card">

                <div class="text-sm text-slate-500">
                    Result
                </div>

                <div class="mt-2">

                    @if($attempt->is_passed)

                        <span class="badge-success">

                            PASSED

                        </span>

                    @else

                        <span class="badge-danger">

                            FAILED

                        </span>

                    @endif

                </div>

            </div>

        </div>

        <div class="page-card">

            <h3 class="text-xl font-bold mb-4">

                Question Review

            </h3>

            <div class="space-y-4">

                @foreach(
                    $attempt->questionAttempts
                    as $item
                )

                    <div
                        class="border rounded-lg p-4">

                        <div class="font-semibold">

                            {{ $item->question->question_text }}

                        </div>

                        <div class="mt-2">

                            @if($item->is_correct)

                                <span class="badge-success">

                                    Correct

                                </span>

                            @else

                                <span class="badge-danger">

                                    Incorrect

                                </span>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

<div>

@if(
    $attempt->is_passed
    &&
    $attempt->quiz->topic_id
)

    @php

        $certificate = \App\Models\Certificate::where(
            'quiz_attempt_id',
            $attempt->id
        )->first();

    @endphp

    @if($certificate)

        <a
            href="{{ route(
                'certificates.show',
                $certificate
            ) }}"
            class="btn-primary">

            View Certificate

        </a>

    @else

        <a
            href="{{ route(
                'topics.learn',
                $attempt->quiz->topic
            ) }}"
            class="btn-primary">

            Back To Course

        </a>

    @endif

@elseif($attempt->quiz->topic_id)

    <a
        href="{{ route(
            'topics.learn',
            $attempt->quiz->topic
        ) }}"
        class="btn-primary">

        Back To Course

    </a>

@else

    <a
        href="{{ route('my-quizzes.index') }}"
        class="btn-primary">

        Back To Quizzes

    </a>

@endif

</div>

    </div>

</x-app-layout>