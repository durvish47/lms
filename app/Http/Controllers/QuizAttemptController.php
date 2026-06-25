<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuestionAttempt;
use Illuminate\Http\Request;
use App\Models\Badge;
use App\Models\Certificate;

class QuizAttemptController extends Controller
{
    public function index()
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        $quizzes = Quiz::with([
            'topic',
            'chapter'
        ])
        ->where('is_published', true)
        ->whereHas(
            'topic.enrollments',
            fn ($query) => $query->where(
                'user_id',
                auth()->id()
            )
        )
        ->latest()
        ->get();

        return view(
            'quiz-attempts.index',
            compact('quizzes')
        );
    }

    public function start(Quiz $quiz)
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        abort_unless(
            $quiz->is_published,
            403
        );

        $attemptCount = QuizAttempt::where(
            'quiz_id',
            $quiz->id
        )
        ->where(
            'user_id',
            auth()->id()
        )
        ->count();

        if (
            $attemptCount >= $quiz->max_attempts
        ) {

            return redirect()
                ->route('my-quizzes.index')
                ->with(
                    'error',
                    'Maximum attempts reached.'
                );
        }

        $quiz->load(
            'questions.options'
        );

        $userId = auth()->id();

        abort_unless(
            $quiz->topic
            && \App\Models\Enrollment::where(
                'user_id',
                $userId
            )
            ->where(
                'topic_id',
                $quiz->topic->id
            )
            ->exists(),
            403
        );

        $totalModules = 0;
        $completedModules = 0;

        $quiz->load(
            'topic.chapters.modules'
        );

        foreach (
            $quiz->topic->chapters
            as $chapter
        ) {

            $totalModules +=
                $chapter->modules->count();

            $completedModules +=
                \App\Models\ModuleProgress::where(
                    'user_id',
                    $userId
                )
                ->whereIn(
                    'module_id',
                    $chapter->modules->pluck('id')
                )
                ->where(
                    'progress_percent',
                    100
                )
                ->count();
        }

        if ($totalModules > 0) {

            $progress =
                round(
                    ($completedModules /
                    $totalModules)
                    * 100
                );

            if ($progress < 100) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Complete all modules before taking the final assessment.'
                    );
            }
        }

        return view(
            'quiz-attempts.start',
            compact('quiz')
        );
    }

    public function submit(
        Request $request,
        Quiz $quiz
    ) {

        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        abort_unless(
            $quiz->is_published,
            403
        );

        $quiz->load('topic');

        abort_unless(
            $quiz->topic
            && \App\Models\Enrollment::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'topic_id',
                $quiz->topic->id
            )
            ->exists(),
            403
        );

        $attemptNumber =
            QuizAttempt::where(
                'quiz_id',
                $quiz->id
            )
            ->where(
                'user_id',
                auth()->id()
            )
            ->count() + 1;

        $attempt = QuizAttempt::create([

            'quiz_id' =>
                $quiz->id,

            'user_id' =>
                auth()->id(),

            'attempt_number' =>
                $attemptNumber,

            'started_at' =>
                now(),

            'submitted_at' =>
                now(),
        ]);

        $correctAnswers = 0;

        $totalQuestions =
            $quiz->questions()->count();
        
        $quiz->load(
            'questions.options'
        );

        foreach (
            $quiz->questions as $question
        ) {

            $isCorrect = false;

            $selectedOptionId = null;

            $answerText = null;

            if (
                $question->question_type
                === 'fill_blank'
            ) {

                $answerText =
                    $request->input(
                        'question_' .
                        $question->id
                    );

                $isCorrect =
                    strtolower(
                        trim(
                            $answerText ?? ''
                        )
                    )
                    ===
                    strtolower(
                        trim(
                            $question
                                ->correct_answer_text
                        )
                    );

            } else {

                $selectedOptionId =
                    $request->input(
                        'question_' .
                        $question->id
                    );

                $selected =
                    $question->options()
                    ->find(
                        $selectedOptionId
                    );

                $isCorrect =
                    $selected?->is_correct
                    ?? false;
            }

            if ($isCorrect) {
                $correctAnswers++;
            }

            QuestionAttempt::create([

                'quiz_attempt_id' =>
                    $attempt->id,

                'question_id' =>
                    $question->id,

                'selected_option_id' =>
                    $selectedOptionId,

                'answer_text' =>
                    $answerText,

                'is_correct' =>
                    $isCorrect,

                'marks_awarded' =>
                    $isCorrect
                        ? $question->marks
                        : 0,
            ]);
        }

        $incorrectAnswers =
            $totalQuestions
            -
            $correctAnswers;

        $scorePercentage =
            $totalQuestions > 0
                ? (
                    $correctAnswers
                    /
                    $totalQuestions
                ) * 100
                : 0;

        $isPassed =
        $scorePercentage >=
        $quiz->passing_percentage;

        $attempt->update([

            'total_questions' =>
                $totalQuestions,

            'correct_answers' =>
                $correctAnswers,

            'incorrect_answers' =>
                $incorrectAnswers,

            'score_percentage' =>
                round(
                    $scorePercentage,
                    2
                ),

            'is_passed' =>
                $isPassed,
        ]);

        $passedQuizzes =
    QuizAttempt::where(
        'user_id',
        auth()->id()
    )
    ->where(
        'is_passed',
        true
    )
    ->count();

if ($passedQuizzes >= 10) {

    $badge =
        Badge::where(
            'title',
            'Knowledge Champion'
        )->first();

    if ($badge) {

        auth()->user()
            ->badges()
            ->syncWithoutDetaching([
                $badge->id => [
                    'earned_at' => now()
                ]
            ]);
    }
}
        if (
    round($scorePercentage, 2)
    >= 100
) {

    $badge =
        \App\Models\Badge::where(
            'title',
            'Quiz Master'
        )->first();

    auth()->user()
        ->badges()
        ->syncWithoutDetaching([
            $badge->id => [
                'earned_at' => now()
            ]
        ]);
}

        if (
    $isPassed &&
    $quiz->topic_id
) {

    $quiz->load('topic');

    Certificate::firstOrCreate(

        [
            'user_id' => auth()->id(),
            'topic_id' => $quiz->topic_id,
        ],

        [
            'quiz_attempt_id' => $attempt->id,

            'certificate_number' =>
                'CERT-' .
                strtoupper(
                    uniqid()
                ),

            'issued_at' => now(),
        ]
    );
}

        return redirect()->route(
            'attempts.result',
            $attempt
        );
    }

    public function result(
        QuizAttempt $attempt
    ) {

        abort_unless(
            auth()->user()->id
            ===
            $attempt->user_id,
            403
        );

$attempt->load([
    'quiz.topic',
    'quiz.chapter',
    'questionAttempts.question'
]);

        return view(
            'quiz-attempts.result',
            compact('attempt')
        );
    }
}
