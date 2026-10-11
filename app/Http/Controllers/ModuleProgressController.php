<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Topic;

class ModuleProgressController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $userId = auth()->id();

        $topics = Topic::query()
            ->select('topics.id', 'topics.title', 'topics.description', 'topics.organization_id')
            ->with([
                'chapters' => fn ($query) => $query
                    ->select('chapters.id', 'chapters.topic_id', 'chapters.title', 'chapters.sort_order')
                    ->orderBy('sort_order')
                    ->orderBy('id'),
                'chapters.modules' => fn ($query) => $query
                    ->select('modules.id', 'modules.chapter_id', 'modules.title', 'modules.sort_order')
                    ->orderBy('sort_order')
                    ->orderBy('id'),
            ])
            ->whereHas('enrollments', fn ($query) => $query->where('user_id', $userId))
            ->get();

        $completedLookup = array_flip(
            ModuleProgress::where('user_id', $userId)
                ->where('progress_percent', 100)
                ->pluck('module_id')
                ->all()
        );
        $certificates = Certificate::where('user_id', $userId)->get()->keyBy('topic_id');

        $learningData = $topics->map(function ($topic) use ($completedLookup, $certificates) {
            $modules = $topic->chapters->flatMap(fn ($chapter) => $chapter->modules);

            $totalModules = $modules->count();
            $completedModules = $modules->filter(fn ($module) => isset($completedLookup[$module->id]))->count();

            $progress = $totalModules > 0
                ? round(($completedModules / $totalModules) * 100)
                : 0;

            $nextModule = $modules->first(fn ($module) => ! isset($completedLookup[$module->id]));

            $certificate = $certificates->get($topic->id);

            return [
                'topic' => $topic,
                'total_modules' => $totalModules,
                'completed_modules' => $completedModules,
                'progress' => $progress,
                'next_module' => $nextModule,
                'has_certificate' => ! is_null($certificate),
                'certificate_id' => $certificate?->id,
            ];
        });

        return view('learning.index', compact('learningData'));
    }

    public function complete(Module $module)
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $module->load('chapter.topic');
        $topic = $module->chapter->topic;

        abort_unless(
            Enrollment::where('user_id', auth()->id())
                ->where('topic_id', $topic->id)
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

        $completedLookup = array_flip(
            ModuleProgress::where('user_id', auth()->id())
            ->where('progress_percent', 100)
            ->pluck('module_id')
            ->all()
        );
        $completedModuleIds = array_keys($completedLookup);

        if (count($completedModuleIds) === 1) {
            $badge = Badge::where('title', 'First Lesson')->first();

            auth()->user()->badges()->syncWithoutDetaching([
                $badge->id => [
                    'earned_at' => now(),
                ],
            ]);
        }

        $topic->load([
            'chapters' => fn ($query) => $query
                ->select('chapters.id', 'chapters.topic_id', 'chapters.title', 'chapters.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'chapters.modules' => fn ($query) => $query
                ->select('modules.id', 'modules.chapter_id', 'modules.title', 'modules.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'quizzes' => fn ($query) => $query
                ->select('quizzes.id', 'quizzes.topic_id', 'quizzes.chapter_id', 'quizzes.title')
                ->orderBy('title'),
            'finalAssessmentQuiz:id,topic_id,chapter_id,title,max_attempts',
        ]);

        $allModules = $topic->chapters->flatMap(fn ($chapter) => $chapter->modules);

        $totalModules = $allModules->count();
        $completedModules = $allModules->filter(fn ($chapterModule) => isset($completedLookup[$chapterModule->id]))->count();

        $progressPercent = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
            : 0;

        Enrollment::where('user_id', auth()->id())
            ->where('topic_id', $topic->id)
            ->update([
                'progress_percent' => $progressPercent,
            ]);

        $currentIndex = $allModules->search(fn ($m) => $m->id === $module->id);
        $nextModule = null;

        if ($currentIndex !== false && $currentIndex < ($allModules->count() - 1)) {
            $nextModule = $allModules[$currentIndex + 1];
        }

        if ($nextModule) {
            return redirect()
                ->route('modules.learn', $nextModule)
                ->with('success', 'Module completed. Moving to next lesson.');
        }

        Enrollment::where('user_id', auth()->id())
            ->where('topic_id', $topic->id)
            ->update([
                'progress_percent' => 100,
                'completed_at' => now(),
                'status' => 'completed',
            ]);

        $badge = Badge::where('title', 'Course Finisher')->first();

        auth()->user()->badges()->syncWithoutDetaching([
            $badge->id => [
                'earned_at' => now(),
            ],
        ]);

        return redirect()
            ->route('topic.completed', $topic)
            ->with('success', 'ðŸŽ‰ Congratulations! Course completed successfully.');
    }

    public function topic(Topic $topic)
    {
        abort_unless(auth()->user()->isLearner(), 403);

        abort_unless(
            Enrollment::where('user_id', auth()->id())
                ->where('topic_id', $topic->id)
                ->exists(),
            403
        );

        $topic->load([
            'chapters' => fn ($query) => $query
                ->select('chapters.id', 'chapters.topic_id', 'chapters.title', 'chapters.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'chapters.modules' => fn ($query) => $query
                ->select('modules.id', 'modules.chapter_id', 'modules.title', 'modules.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
        ]);

        $completedLookup = array_flip(
            ModuleProgress::where('user_id', auth()->id())
            ->where('progress_percent', 100)
            ->pluck('module_id')
            ->all()
        );
        $completedModuleIds = array_keys($completedLookup);

        $allModules = $topic->chapters->flatMap(fn ($chapter) => $chapter->modules);
        $totalModules = $allModules->count();
        $completedModules = $allModules->filter(fn ($module) => isset($completedLookup[$module->id]))->count();
        $nextModuleId = null;

        foreach ($allModules as $moduleItem) {
            if (! isset($completedLookup[$moduleItem->id])) {
                $nextModuleId = $moduleItem->id;
                break;
            }
        }

        $progress = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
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
        abort_unless(auth()->user()->isLearner(), 403);

        abort_unless(
            Enrollment::where('user_id', auth()->id())
                ->where('topic_id', $topic->id)
                ->exists(),
            403
        );

        $topic->loadMissing('finalAssessmentQuiz:id,topic_id,chapter_id,title,max_attempts');
        $quiz = $topic->finalAssessmentQuiz;

        $certificate = Certificate::where('user_id', auth()->id())
            ->where('topic_id', $topic->id)
            ->first();

        $attemptCount = $quiz
            ? \App\Models\QuizAttempt::where('quiz_id', $quiz->id)
                ->where('user_id', auth()->id())
                ->count()
            : 0;

        $remainingAttempts = $quiz
            ? max(0, $quiz->max_attempts - $attemptCount)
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
