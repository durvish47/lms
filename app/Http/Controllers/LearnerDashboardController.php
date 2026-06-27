<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;

class LearnerDashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $userId = auth()->id();

        $enrolledTopics = Enrollment::where('user_id', $userId)->count();

        $quizStats = QuizAttempt::where('user_id', $userId)
            ->selectRaw('count(*) as attempts, coalesce(max(score_percentage), 0) as best_score, coalesce(avg(score_percentage), 0) as average_score')
            ->first();

        $moduleStats = ModuleProgress::where('user_id', $userId)
            ->selectRaw('count(*) as total, sum(case when progress_percent = 100 then 1 else 0 end) as completed')
            ->first();

        $completedModules = (int) ($moduleStats->completed ?? 0);
        $totalModuleProgress = (int) ($moduleStats->total ?? 0);
        $pendingModules = max(0, $totalModuleProgress - $completedModules);

        $quizAttempts = (int) ($quizStats->attempts ?? 0);
        $bestScore = (float) ($quizStats->best_score ?? 0);
        $averageScore = round((float) ($quizStats->average_score ?? 0), 2);

        $recentAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $totalProgress = ($completedModules + $pendingModules) > 0
            ? round(($completedModules / ($completedModules + $pendingModules)) * 100)
            : 0;

        $activeEnrollments = Enrollment::with('topic')
            ->where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return view(
            'dashboards.learner',
            compact(
                'enrolledTopics',
                'completedModules',
                'pendingModules',
                'quizAttempts',
                'averageScore',
                'recentAttempts',
                'totalProgress',
                'activeEnrollments',
                'bestScore'
            )
        );
    }

}
