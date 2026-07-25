<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\QuestionAttempt;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $search = trim((string) request()->query('search', ''));

        $quizzes = Quiz::query()
            ->select('id', 'organization_id', 'topic_id', 'chapter_id', 'title', 'description', 'passing_percentage', 'max_attempts', 'is_published', 'created_at')
            ->with([
                'topic:id,title',
                'chapter:id,title',
            ])
            ->where('is_published', true)
            ->whereHas('topic.enrollments', fn ($query) => $query->where('user_id', auth()->id()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('topic', fn ($topicQuery) => $topicQuery->where('title', 'like', "%{$search}%"))
                        ->orWhereHas('chapter', fn ($chapterQuery) => $chapterQuery->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->get();

        return view('quiz-attempts.index', compact('quizzes'));
    }

    public function start(Quiz $quiz)
    {
        abort_unless(auth()->user()->isLearner(), 403);
        abort_unless($quiz->is_published, 403);

        $userId = auth()->id();

        $attemptCount = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $userId)
            ->count();

        if ($attemptCount >= $quiz->max_attempts) {
            return redirect()
                ->route('my-quizzes.index')
                ->with('error', 'Maximum attempts reached.');
        }

        $quiz->load([
            'topic:id,title',
            'questions' => fn ($query) => $query
                ->select('questions.id', 'questions.question_text', 'questions.question_type', 'questions.correct_answer_text', 'questions.marks')
                ->with([
                    'options' => fn ($optionQuery) => $optionQuery
                        ->select('question_options.id', 'question_options.question_id', 'question_options.option_text', 'question_options.is_correct'),
                ]),
        ]);

        abort_unless(
            $quiz->topic
                && Enrollment::where('user_id', $userId)
                    ->where('topic_id', $quiz->topic->id)
                    ->exists(),
            403
        );

        $totalModules = Module::query()
            ->whereHas('chapter', fn ($chapterQuery) => $chapterQuery->where('topic_id', $quiz->topic->id))
            ->count();

        $completedModules = ModuleProgress::query()
            ->join('modules', 'modules.id', '=', 'module_progress.module_id')
            ->join('chapters', 'chapters.id', '=', 'modules.chapter_id')
            ->where('module_progress.user_id', $userId)
            ->where('module_progress.progress_percent', 100)
            ->where('chapters.topic_id', $quiz->topic->id)
            ->count();

        if ($totalModules > 0) {
            $progress = round(($completedModules / $totalModules) * 100);

            if ($progress < 100) {
                return redirect()
                    ->back()
                    ->with('error', 'Complete all modules before taking the final assessment.');
            }
        }

        return view('quiz-attempts.start', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        abort_unless(auth()->user()->isLearner(), 403);
        abort_unless($quiz->is_published, 403);

        $quiz->load('topic:id,title');

        abort_unless(
            $quiz->topic
                && Enrollment::where('user_id', auth()->id())
                    ->where('topic_id', $quiz->topic->id)
                    ->exists(),
            403
        );

        $attemptNumber = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', auth()->id())
            ->count() + 1;

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'attempt_number' => $attemptNumber,
            'started_at' => now(),
            'submitted_at' => now(),
        ]);

        $quiz->load([
            'questions' => fn ($query) => $query
                ->select('questions.id', 'questions.question_text', 'questions.question_type', 'questions.correct_answer_text', 'questions.marks')
                ->with([
                    'options' => fn ($optionQuery) => $optionQuery
                        ->select('question_options.id', 'question_options.question_id', 'question_options.option_text', 'question_options.is_correct'),
                ]),
        ]);

        $totalQuestions = $quiz->questions->count();
        $correctAnswers = 0;

        foreach ($quiz->questions as $question) {
            $isCorrect = false;
            $selectedOptionId = null;
            $answerText = null;

            if ($question->question_type === 'fill_blank') {
                $answerText = $request->input('question_' . $question->id);

                $isCorrect = strtolower(trim($answerText ?? '')) === strtolower(trim($question->correct_answer_text));
            } else {
                $selectedOptionId = $request->input('question_' . $question->id);
                $selected = $question->options->firstWhere('id', $selectedOptionId);
                $isCorrect = (bool) ($selected?->is_correct ?? false);
            }

            if ($isCorrect) {
                $correctAnswers++;
            }

            QuestionAttempt::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option_id' => $selectedOptionId,
                'answer_text' => $answerText,
                'is_correct' => $isCorrect,
                'marks_awarded' => $isCorrect ? $question->marks : 0,
            ]);
        }

        $incorrectAnswers = $totalQuestions - $correctAnswers;
        $scorePercentage = $totalQuestions > 0
            ? ($correctAnswers / $totalQuestions) * 100
            : 0;
        $isPassed = $scorePercentage >= $quiz->passing_percentage;

        $attempt->update([
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'incorrect_answers' => $incorrectAnswers,
            'score_percentage' => round($scorePercentage, 2),
            'is_passed' => $isPassed,
        ]);

        $awardedBadges = [];

        $awardBadge = function (string $title) use (&$awardedBadges) {
            $badge = Badge::where('title', $title)->first();

            if (! $badge) {
                return;
            }

            if (auth()->user()->badges()->whereKey($badge->id)->exists()) {
                return;
            }

            auth()->user()->badges()->syncWithoutDetaching([
                $badge->id => [
                    'earned_at' => now(),
                ],
            ]);

            $awardedBadges[] = $badge;
        };

        $passedQuizzes = QuizAttempt::where('user_id', auth()->id())
            ->where('is_passed', true)
            ->count();

        if ($passedQuizzes >= 10) {
            $awardBadge('Knowledge Champion');
        }

        if (round($scorePercentage, 2) >= 100) {
            $awardBadge('Quiz Master');
        }

        $certificate = null;

        if ($isPassed && $quiz->topic_id) {
            $certificate = Certificate::firstOrCreate(
                [
                    'user_id' => auth()->id(),
                    'topic_id' => $quiz->topic_id,
                ],
                [
                    'quiz_attempt_id' => $attempt->id,
                    'certificate_number' => 'CERT-' . strtoupper(uniqid()),
                    'issued_at' => now(),
                ]
            );

            Enrollment::where('user_id', auth()->id())
                ->where('topic_id', $quiz->topic_id)
                ->update([
                    'progress_percent' => 100,
                    'completed_at' => now(),
                    'status' => 'completed',
                ]);
        }

        return redirect()
            ->route('attempts.result', $attempt)
            ->with('awarded_badges', $awardedBadges);
    }

    public function result(QuizAttempt $attempt)
    {
        abort_unless(auth()->user()->id === $attempt->user_id, 403);

        $attempt->load([
            'quiz:id,topic_id,chapter_id,title',
            'quiz.topic:id,title',
            'quiz.chapter:id,title',
            'questionAttempts' => fn ($query) => $query
                ->select('id', 'quiz_attempt_id', 'question_id', 'selected_option_id', 'answer_text', 'is_correct', 'marks_awarded'),
            'questionAttempts.question:id,question_text',
        ]);

        $certificate = null;

        if ($attempt->is_passed && $attempt->quiz?->topic_id) {
            $certificate = Certificate::where('user_id', auth()->id())
                ->where('topic_id', $attempt->quiz->topic_id)
                ->first();
        }

        $awardedBadges = collect(session()->pull('awarded_badges', []));

        return view('quiz-attempts.result', compact('attempt', 'certificate', 'awardedBadges'));
    }
}
