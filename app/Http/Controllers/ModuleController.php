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
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer'],
            'chapter_ids' => ['nullable', 'array'],
            'chapter_ids.*' => ['integer'],
            'content_type' => ['nullable', Rule::in(['text', 'video', 'pdf', 'audio', 'link'])],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $topicIds = collect($validated['topic_ids'] ?? [])
            ->filter()
            ->map(fn ($topicId) => (int) $topicId)
            ->unique()
            ->values();
        $chapterIds = collect($validated['chapter_ids'] ?? [])
            ->filter()
            ->map(fn ($chapterId) => (int) $chapterId)
            ->unique()
            ->values();

        $modules = Module::with('chapter.topic')
            ->whereHas('chapter.topic', function ($topicQuery) use ($user, $topicIds, $chapterIds) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where(function ($query) use ($user) {
                        $query->whereNull('organization_id')
                            ->orWhere('organization_id', $user->organization_id);
                    });
                }

                if ($topicIds->isNotEmpty()) {
                    $topicQuery->whereIn('topics.id', $topicIds);
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when(
                $chapterIds->isNotEmpty(),
                fn ($query) => $query->whereIn('chapter_id', $chapterIds)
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
                fn ($query) => $query->where(function ($topicQuery) use ($user) {
                    $topicQuery->whereNull('organization_id')
                        ->orWhere('organization_id', $user->organization_id);
                })
            )
            ->orderBy('title')
            ->get();

        $chapters = Chapter::query()
            ->whereHas('topic', function ($topicQuery) use ($user) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where(function ($query) use ($user) {
                        $query->whereNull('organization_id')
                            ->orWhere('organization_id', $user->organization_id);
                    });
                }
            })
            ->orderBy('title')
            ->get();

        return view('modules.index', compact('modules', 'topics', 'chapters'));
    }

    public function create(): View
    {
        $user = auth()->user();

        $chapters = $this->availableChapters();
        $selectedChapterId = old('chapter_id', $chapters->first()?->id);
        $chapterModules = $selectedChapterId
            ? $this->orderedModulesForChapter((int) $selectedChapterId)
            : collect();
        $positionOptions = range(1, max(1, $chapterModules->count() + 1));
        $chapterModuleMap = $this->chapterModuleMap($chapters);

        return view('modules.create', compact('chapters', 'selectedChapterId', 'chapterModules', 'positionOptions', 'chapterModuleMap'));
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

        DB::transaction(function () use ($request, $chapter) {
            $module = Module::create([
                'chapter_id' => $chapter->id,
                'title' => $request->title,
                'content' => $request->content,
                'content_url' => $request->content_url,
                'content_type' => $request->content_type,
                'sort_order' => $request->sort_order ?? 1,
                'is_published' => false,
            ]);

            $this->resequenceChapterModules(
                $chapter->id,
                $module,
                (int) $request->input('sort_order', 1)
            );
        });

        return redirect()
            ->route('modules.index')
            ->with('success', 'Module created successfully.');
    }

    public function manage(Module $module): View
    {
        $this->authorizeModule($module);

        $module->load('chapter.topic');
        $chapterModules = $this->orderedModulesForChapter($module->chapter_id);

        return view('modules.show', compact('module', 'chapterModules'));
    }

    public function edit(Module $module): View
    {
        $this->authorizeModule($module);

        $chapters = $this->availableChapters();
        $chapterModules = $this->orderedModulesForChapter($module->chapter_id);
        $positionOptions = range(1, max(1, $chapterModules->count()));
        $chapterModuleMap = $this->chapterModuleMap($chapters);

        return view('modules.edit', compact('module', 'chapters', 'chapterModules', 'positionOptions', 'chapterModuleMap'));
    }

    public function update(StoreModuleRequest $request, Module $module): RedirectResponse
    {
        $this->authorizeModule($module);

        $originalChapterId = $module->chapter_id;
        $chapter = Chapter::with('topic')->findOrFail($request->chapter_id);
        $this->authorizeChapter($chapter);

        DB::transaction(function () use ($request, $module, $chapter, $originalChapterId) {
            $module->update([
                'chapter_id' => $chapter->id,
                'title' => $request->title,
                'content' => $request->content,
                'content_url' => $request->content_url,
                'content_type' => $request->content_type,
                'sort_order' => $request->sort_order ?? 1,
            ]);

            if ($originalChapterId !== $chapter->id) {
                $this->resequenceChapterModules($originalChapterId);
            }

            $this->resequenceChapterModules(
                $chapter->id,
                $module,
                (int) $request->input('sort_order', 1)
            );
        });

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
                || $topic->organization_id === null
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

        $videoEmbedUrl = $module->content_type === 'video'
            ? $this->resolveVideoEmbedUrl($module->content_url)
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
                'videoEmbedUrl',
                'completedModules',
                'accessibleModules'
            )
        );
    }

    private function availableChapters()
    {
        $user = auth()->user();

        return Chapter::with(['topic.creator', 'topic.organization', 'modules' => function ($query) {
                $query->orderBy('sort_order')->orderBy('id');
            }])
            ->whereHas('topic', function ($query) use ($user) {
                if (!$user->isSuperAdmin()) {
                    $query->where('organization_id', $user->organization_id);
                }
            })
            ->orderBy('sort_order')
            ->get();
    }

    private function chapterModuleMap($chapters): array
    {
        return $chapters->mapWithKeys(function (Chapter $chapter) {
            return [
                (string) $chapter->id => $chapter->modules
                    ->map(function (Module $module) use ($chapter) {
                        return [
                            'id' => $module->id,
                            'title' => $module->title,
                            'sort_order' => $module->sort_order,
                            'excerpt' => \Illuminate\Support\Str::limit(strip_tags((string) $module->content), 80) ?: 'No content provided.',
                            'is_current' => false,
                            'chapter_title' => $chapter->title,
                        ];
                    })
                    ->values()
                    ->all(),
            ];
        })->all();
    }

    private function orderedModulesForChapter(int $chapterId)
    {
        return Module::query()
            ->where('chapter_id', $chapterId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function resequenceChapterModules(int $chapterId, ?Module $module = null, ?int $desiredOrder = null): void
    {
        $modules = Module::query()
            ->where('chapter_id', $chapterId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        if ($module && $module->chapter_id === $chapterId) {
            $modules = $modules
                ->reject(fn ($item) => $item->id === $module->id)
                ->values();

            $position = max(1, min($desiredOrder ?? $module->sort_order, $modules->count() + 1));

            $modules->splice($position - 1, 0, [$module]);
        }

        foreach ($modules as $index => $item) {
            if ((int) $item->sort_order !== $index + 1) {
                $item->updateQuietly([
                    'sort_order' => $index + 1,
                ]);
            }
        }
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

    private function resolveVideoEmbedUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false || empty($parts['host'])) {
            if (preg_match('/^(?:https?:\/\/)?(?:www\.)?(?:youtube\.com|youtu\.be|youtube-nocookie\.com)\//i', $url)) {
                $parts = parse_url('https://' . ltrim($url, '/'));
            } else {
                return $url;
            }
        }

        $host = strtolower($parts['host']);
        $path = trim($parts['path'] ?? '', '/');

        $isYouTubeHost = str_contains($host, 'youtube.com')
            || str_contains($host, 'youtube-nocookie.com')
            || str_contains($host, 'youtu.be');

        if (! $isYouTubeHost) {
            return $url;
        }

        if (str_starts_with($path, 'embed/')) {
            return $url;
        }

        $videoId = null;

        if (str_contains($host, 'youtu.be')) {
            $videoId = $path !== '' ? explode('/', $path)[0] : null;
        } elseif (str_starts_with($path, 'shorts/')) {
            $videoId = explode('/', $path)[1] ?? null;
        } elseif (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            $videoId = $query['v'] ?? null;
        }

        if (! $videoId) {
            return $url;
        }

        return 'https://www.youtube.com/embed/' . $videoId;
    }
}
