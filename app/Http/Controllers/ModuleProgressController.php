<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Module;
use App\Models\Enrollment;
use App\Models\ModuleProgress;
use App\Models\Certificate;

class ModuleProgressController extends Controller
{
    public function index()
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        $userId = auth()->id();

        $topics = Topic::with([
            'chapters.modules'
        ])
        ->whereHas(
            'enrollments',
            fn ($query) =>
                $query->where(
                    'user_id',
                    $userId
                )
        )
        ->get();

        $completedIds = ModuleProgress::where(
            'user_id',
            $userId
        )->pluck('module_id');

        $learningData = $topics->map(function ($topic) use ($completedIds) {

            $modules = $topic->chapters
                ->flatMap(fn ($chapter) => $chapter->modules);

            $totalModules = $modules->count();

            $completedModules = $modules
                ->whereIn('id', $completedIds)
                ->count();

            $progress = $totalModules > 0
                ? round(
                    ($completedModules / $totalModules) * 100
                )
                : 0;

            $nextModule = $modules
                ->whereNotIn('id', $completedIds)
                ->sortBy('sort_order')
                ->first();

            $certificate = Certificate::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'topic_id',
                $topic->id
            )
            ->first();

            return [
                'topic' => $topic,
                'total_modules' => $totalModules,
                'completed_modules' => $completedModules,
                'progress' => $progress,
                'next_module' => $nextModule,

                'has_certificate' => !is_null($certificate),

                'certificate_id' => $certificate?->id,
            ];
        });

        return view(
            'learning.index',
            compact('learningData')
        );
    }

public function complete(Module $module)
{
    abort_unless(
    auth()->user()->isLearner(),
    403
    );

    $module->load('chapter.topic');
    $topic = $module->chapter->topic;

    abort_unless(
        Enrollment::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'topic_id',
            $topic->id
        )
        ->exists(),
        403
    );

ModuleProgress::updateOrCreate(
    [
        'user_id' => auth()->id(),
        'module_id' => $module->id,
    ],
    [
        'started_at' => now(),
        'completed_at' => now(),
        'progress_percent' => 100,
    ]
);

$completedCount =
    ModuleProgress::where(
        'user_id',
        auth()->id()
    )
    ->where(
        'progress_percent',
        100
    )
    ->count();

if ($completedCount === 1) {

    $badge =
        \App\Models\Badge::where(
            'title',
            'First Lesson'
        )->first();

    auth()->user()
        ->badges()
        ->syncWithoutDetaching([
            $badge->id => [
                'earned_at' => now()
            ]
        ]);
}

$topic->load([
    'chapters.modules',
    'quizzes'
]);

$totalModules = 0;
$completedModules = 0;

foreach ($topic->chapters as $chapter) {

    $totalModules += $chapter->modules->count();

    $completedModules += ModuleProgress::where(
        'user_id',
        auth()->id()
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

$progressPercent =
    $totalModules > 0
    ? round(
        ($completedModules / $totalModules) * 100
    )
    : 0;

Enrollment::where(
    'user_id',
    auth()->id()
)
->where(
    'topic_id',
    $topic->id
)
->update([
    'progress_percent' => $progressPercent,
]);

$allModules = collect();

foreach (
    $topic->chapters->sortBy('sort_order')
    as $chapter
) {

    foreach (
        $chapter->modules->sortBy('sort_order')
        as $chapterModule
    ) {

        $allModules->push($chapterModule);
    }
}

$currentIndex = $allModules->search(
    fn ($m) => $m->id === $module->id
);

$nextModule = null;

if (
    $currentIndex !== false &&
    $currentIndex < ($allModules->count() - 1)
) {

    $nextModule =
        $allModules[$currentIndex + 1];
}

if ($nextModule) {

    return redirect()
        ->route(
            'modules.learn',
            $nextModule
        )
        ->with(
            'success',
            'Module completed. Moving to next lesson.'
        );
}

Enrollment::where(
    'user_id',
    auth()->id()
)
->where(
    'topic_id',
    $topic->id
)
->update([
    'progress_percent' => 100,
    'completed_at' => now(),
    'status' => 'completed',
]);

$badge =
    \App\Models\Badge::where(
        'title',
        'Course Finisher'
    )->first();

auth()->user()
    ->badges()
    ->syncWithoutDetaching([
        $badge->id => [
            'earned_at' => now()
        ]
    ]);

$completedCount =
    ModuleProgress::where(
        'user_id',
        auth()->id()
    )
    ->where(
        'progress_percent',
        100
    )
    ->count();

if ($completedCount == 1) {

    $badge = Badge::where(
        'title',
        'First Lesson'
    )->first();

    auth()->user()
        ->badges()
        ->syncWithoutDetaching([
            $badge->id => [
                'earned_at' => now()
            ]
        ]);
}

return redirect()
    ->route(
        'topic.completed',
        $topic
    )
    ->with(
        'success',
        '🎉 Congratulations! Course completed successfully.'
    );


}


   public function topic(Topic $topic)
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        abort_unless(
            Enrollment::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'topic_id',
                $topic->id
            )
            ->exists(),
            403
        );

        $topic->load([
            'chapters.modules',
            'quizzes'
        ]);

        $completedModuleIds = ModuleProgress::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'progress_percent',
            100
        )
        ->pluck('module_id')
        ->toArray();

        $totalModules = 0;
        $completedModules = 0;
        $nextModuleId = null;

        foreach ($topic->chapters as $chapter) {

            $totalModules += $chapter->modules->count();

            foreach ($chapter->modules as $module) {

                if (
                    in_array(
                        $module->id,
                        $completedModuleIds
                    )
                ) {
                    $completedModules++;
                }

                if (
                    !$nextModuleId &&
                    !in_array(
                        $module->id,
                        $completedModuleIds
                    )
                ) {
                    $nextModuleId = $module->id;
                }
            }
        }

        $progress =
            $totalModules > 0
            ? round(
                ($completedModules / $totalModules) * 100
            )
            : 0;

        return view(
            'learning.topic',
            compact(
                'topic',
                'progress',
                'completedModules',
                'totalModules',
                'completedModuleIds',
                'nextModuleId'
            )
        );
    }

    public function completed(Topic $topic)
{
abort_unless(
auth()->user()->isLearner(),
403
);

abort_unless(
    Enrollment::where(
        'user_id',
        auth()->id()
    )
    ->where(
        'topic_id',
        $topic->id
    )
    ->exists(),
    403
);

$enrolled = Enrollment::where(
    'user_id',
    auth()->id()
)
->where(
    'topic_id',
    $topic->id
)
->exists();

abort_unless(
    $enrolled,
    403
);

$quiz =
    $topic->quizzes()
          ->first();

$certificate = Certificate::where(
    'user_id',
    auth()->id()
)
->where(
    'topic_id',
    $topic->id
)
->first();

$attemptCount = $quiz
    ? \App\Models\QuizAttempt::where(
        'quiz_id',
        $quiz->id
    )
    ->where(
        'user_id',
        auth()->id()
    )
    ->count()
    : 0;

$remainingAttempts = $quiz
    ? max(
        0,
        $quiz->max_attempts - $attemptCount
    )
    : null;

$certificateStatus = $certificate
    ? 'Certificate issued'
    : ($quiz
        ? ($remainingAttempts > 0
            ? 'Final assessment available'
            : 'Assessment attempts exhausted')
        : 'No final assessment assigned');

return view(
    'learning.completed',
    compact(
        'topic',
        'quiz',
        'certificate',
        'attemptCount',
        'remainingAttempts',
        'certificateStatus'
    )
);


}

}
