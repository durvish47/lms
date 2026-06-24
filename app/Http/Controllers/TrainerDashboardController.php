<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Topic;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class TrainerDashboardController extends Controller
{
    public function index()
    {
        abort_unless(
            auth()->user()->isTrainer(),
            403
        );

        $trainerId = auth()->id();

        $topics = Topic::where(
            'created_by',
            $trainerId
        )->count();

        $questions = Question::where(
            'created_by',
            $trainerId
        )->count();

        $quizzes = Quiz::where(
            'created_by',
            $trainerId
        )->count();

        $learners = User::role('learner')
            ->where(
                'organization_id',
                auth()->user()->organization_id
            )
            ->count();

        $attempts = QuizAttempt::count();

        $averageScore =
            round(
                QuizAttempt::avg(
                    'score_percentage'
                ) ?? 0,
                2
            );

        $recentAttempts =
            QuizAttempt::with([
                'quiz',
                'user'
            ])
            ->latest()
            ->take(10)
            ->get();

        return view(
            'dashboards.trainer',
            compact(
                'topics',
                'questions',
                'quizzes',
                'learners',
                'attempts',
                'averageScore',
                'recentAttempts'
            )
        );
    }
}