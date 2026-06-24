<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\Certificate;

class LearnerDashboardController extends Controller
{
    public function index()
    {
        abort_unless(
        auth()->user()->isLearner(),
        403
        );

$enrolledTopics = Enrollment::where(
    'user_id',
    auth()->id()
)->count();

$bestScore =
    QuizAttempt::where(
        'user_id',
        auth()->id()
    )
    ->max(
        'score_percentage'
    ) ?? 0;

$completedModules = ModuleProgress::where(
    'user_id',
    auth()->id()
)
->where(
    'progress_percent',
    100
)
->count();

$totalModuleProgress = ModuleProgress::where(
    'user_id',
    auth()->id()
)->count();

$pendingModules = max(
    0,
    $totalModuleProgress - $completedModules
);

$quizAttempts = QuizAttempt::where(
    'user_id',
    auth()->id()
)->count();

$averageScore = round(
    QuizAttempt::where(
        'user_id',
        auth()->id()
    )->avg(
        'score_percentage'
    ) ?? 0,
    2
);

$recentAttempts = QuizAttempt::with('quiz')
    ->where(
        'user_id',
        auth()->id()
    )
    ->latest()
    ->take(5)
    ->get();

$totalProgress =
    ($completedModules + $pendingModules) > 0
    ? round(
        ($completedModules /
        ($completedModules + $pendingModules))
        * 100
    )
    : 0;

    $certificateCount =
        Certificate::where(
            'user_id',
            auth()->id()
        )->count();

$activeEnrollments = Enrollment::with('topic')
    ->where(
        'user_id',
        auth()->id()
    )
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
