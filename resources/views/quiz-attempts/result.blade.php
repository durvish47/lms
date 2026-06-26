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

        @if($awardedBadges->isNotEmpty())

            <div class="page-card">

                <h3 class="text-xl font-bold mb-4">
                    Earned Badges
                </h3>

                <div class="flex flex-wrap gap-3">

                    @foreach($awardedBadges as $badge)

                        <span class="inline-flex items-center rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-800">
                            {{ $badge->title }}
                        </span>

                    @endforeach

                </div>

            </div>

        @endif

        <div class="page-card">

            <h3 class="text-xl font-bold mb-4">
                Question Review
            </h3>

            <div class="space-y-4">

                @foreach($attempt->questionAttempts as $item)

                    <div class="border rounded-lg p-4">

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

        <div class="flex flex-wrap gap-3">

            @if($attempt->is_passed && $certificate)

                <a
                    href="{{ route('certificates.show', $certificate) }}"
                    class="btn-primary">

                    View Certificate

                </a>

                <a
                    href="{{ route('certificates.download', $certificate) }}"
                    class="btn-primary">

                    Download Certificate

                </a>

            @endif

            @if($attempt->quiz->topic_id)

                <a
                    href="{{ route('topics.learn', $attempt->quiz->topic) }}"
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

            <a
                href="{{ route('my-learning.index') }}"
                class="btn-primary">

                Back to My Learning

            </a>

        </div>

    </div>

</x-app-layout>
