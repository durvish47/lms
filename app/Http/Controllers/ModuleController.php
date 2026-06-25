<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Http\Requests\StoreModuleRequest;

class ModuleController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $modules = Module::with('chapter.topic')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->whereHas(
                    'chapter.topic',
                    fn ($topicQuery) => $topicQuery->where(
                        'organization_id',
                        $user->organization_id
                    )
                )
            )
            ->orderBy('sort_order')
            ->get();

        return view('modules.index', compact('modules'));
    }

    public function create()
    {
        $user = auth()->user();

        $chapters = Chapter::whereHas(
            'topic',
            function ($query) use ($user) {

                if (!$user->isSuperAdmin()) {

                    $query->where(
                        'organization_id',
                        $user->organization_id
                    );
                }
            }
        )->get();
        return view('modules.create', compact('chapters'));
    }

    public function store(StoreModuleRequest $request)
    {
        $user = auth()->user();
        $chapter = Chapter::with('topic')->findOrFail(
            $request->chapter_id
        );

        abort_unless(
            $user->isSuperAdmin()
                || $chapter->topic->organization_id === $user->organization_id,
            403
        );

        Module::create([
            'chapter_id' => $chapter->id,
            'title' => $request->title,
            'content' => $request->content,
            'content_url' => $request->content_url,
            'content_type' => $request->content_type,
            'sort_order' => $request->sort_order ?? 1,
            'is_published' => false,
        ]);

        return redirect()->route('modules.index');
    }

    public function show(Module $module)
    {
        $user = auth()->user();

        $module->load(
            'chapter.topic'
        );

        $topic = $module->chapter
            ->topic;

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === $user->organization_id,
            403
        );

        if ($user->isLearner()) {
            abort_unless(
                Enrollment::where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'topic_id',
                    $topic->id
                )
                ->exists(),
                403
            );
        }

        $topic->load([
            'chapters.modules'
        ]);

        $allModules = collect();

        foreach (
            $topic->chapters
                ->sortBy('sort_order')
            as $chapter
        ) {

            foreach (
                $chapter->modules
                    ->sortBy('sort_order')
                as $m
            ) {
                $allModules->push($m);
            }
        }

        $currentIndex = $allModules
            ->search(
                fn($m) =>
                $m->id === $module->id
            );

        $previousModule =
            $currentIndex > 0
                ? $allModules[$currentIndex - 1]
                : null;

        $nextModule =
            $currentIndex <
            ($allModules->count() - 1)
                ? $allModules[$currentIndex + 1]
                : null;

        $completedModules =
            \App\Models\ModuleProgress::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'progress_percent',
                100
            )
            ->pluck('module_id')
            ->toArray();

            $accessibleModules = [];

        foreach ($allModules as $index => $item) {

            if ($index === 0) {

                $accessibleModules[] = $item->id;

                continue;
            }

            $previous = $allModules[$index - 1];

            if (
                in_array(
                    $previous->id,
                    $completedModules
                )
            ) {
                $accessibleModules[] = $item->id;
            }
        }

        return view(
            'modules.learn',
            compact(
                'module',
                'topic',
                'previousModule',
                'nextModule',
                'completedModules',
                'accessibleModules'
            )
        );
    }
}
