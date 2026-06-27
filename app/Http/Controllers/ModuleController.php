<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Http\Requests\StoreModuleRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'topic_id' => ['nullable', 'integer'],
            'chapter_id' => ['nullable', 'integer'],
            'content_type' => ['nullable', Rule::in(['text', 'video', 'pdf', 'audio', 'link'])],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $topicId = $validated['topic_id'] ?? null;
        $chapterId = $validated['chapter_id'] ?? null;

        if ($topicId) {
            $topicQuery = \App\Models\Topic::query();

            if (! $user->isSuperAdmin()) {
                $topicQuery->where('organization_id', $user->organization_id);
            }

            abort_unless($topicQuery->whereKey($topicId)->exists(), 403);
        }

        if ($chapterId) {
            $chapterQuery = Chapter::query()->whereHas('topic', function ($topicQuery) use ($user, $topicId) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where('organization_id', $user->organization_id);
                }

                if ($topicId) {
                    $topicQuery->whereKey($topicId);
                }
            });

            abort_unless($chapterQuery->whereKey($chapterId)->exists(), 403);
        }

        $modules = Module::with('chapter.topic')
            ->whereHas('chapter.topic', function ($topicQuery) use ($user, $topicId, $chapterId) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where('organization_id', $user->organization_id);
                }

                if ($topicId) {
                    $topicQuery->whereKey($topicId);
                }

                if ($chapterId) {
                    $topicQuery->whereHas('chapters', fn ($chapterQuery) => $chapterQuery->whereKey($chapterId));
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['chapter_id'] ?? null),
                fn ($query) => $query->where('chapter_id', $validated['chapter_id'])
            )
            ->when(
                ! empty($validated['content_type'] ?? null),
                fn ($query) => $query->where('content_type', $validated['content_type'])
            )
            ->when(
                ! empty($validated['published'] ?? null),
                fn ($query) => $query->where('is_published', $validated['published'] === 'published')
            )
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        $topics = \App\Models\Topic::query()
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->orderBy('title')
            ->get();

        $chapters = Chapter::query()
            ->whereHas('topic', function ($topicQuery) use ($user) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where('organization_id', $user->organization_id);
                }
            })
            ->orderBy('title')
            ->get();

        return view('modules.index', compact('modules', 'topics', 'chapters'));
    }

    public function create(): View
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

    public function store(StoreModuleRequest $request): RedirectResponse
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

        return redirect()
            ->route('modules.index')
            ->with('success', 'Module created successfully.');
    }

    public function manage(Module $module): View
    {
        $this->authorizeModule($module);

        $module->load('chapter.topic');

        return view('modules.show', compact('module'));
    }

    public function edit(Module $module): View
    {
        $this->authorizeModule($module);

        $chapters = $this->availableChapters();

        return view('modules.edit', compact('module', 'chapters'));
    }

    public function update(StoreModuleRequest $request, Module $module): RedirectResponse
    {
        $this->authorizeModule($module);

        $chapter = Chapter::with('topic')->findOrFail($request->chapter_id);
        $this->authorizeChapter($chapter);

        $module->update([
            'chapter_id' => $chapter->id,
            'title' => $request->title,
            'content' => $request->content,
            'content_url' => $request->content_url,
            'content_type' => $request->content_type,
            'sort_order' => $request->sort_order ?? 1,
        ]);

        return redirect()
            ->route('modules.show', $module)
            ->with('success', 'Module updated successfully.');
    }

    public function togglePublish(Module $module): RedirectResponse
    {
        $this->authorizeModule($module);

        $module->update([
            'is_published' => !$module->is_published,
        ]);

        return back()->with(
            'success',
            $module->is_published ? 'Module published successfully.' : 'Module unpublished successfully.'
        );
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

    private function availableChapters()
    {
        $user = auth()->user();

        return Chapter::with('topic')
            ->whereHas('topic', function ($query) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $query->where('organization_id', $user->organization_id);
                }
            })
            ->get();
    }

    private function authorizeModule(Module $module): void
    {
        $module->loadMissing('chapter.topic');

        $this->authorizeChapter($module->chapter);
    }

    private function authorizeChapter(Chapter $chapter): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $chapter->topic->organization_id === $user->organization_id,
            403
        );
    }
}
