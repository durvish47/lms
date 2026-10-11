<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreQuizRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_ids' => ['nullable', 'array'],
            'organization_ids.*' => ['integer'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer'],
            'chapter_ids' => ['nullable', 'array'],
            'chapter_ids.*' => ['integer'],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $organizationIds = collect($validated['organization_ids'] ?? [])
            ->filter()
            ->map(fn ($organizationId) => (int) $organizationId)
            ->unique()
            ->values();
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

        $quizzes = Quiz::with([
            'topic',
            'chapter',
        ])
            ->when($user->isSuperAdmin() && $organizationIds->isNotEmpty(), fn ($query) => $query->whereIn('organization_id', $organizationIds))
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                $topicIds->isNotEmpty(),
                fn ($query) => $query->whereIn('topic_id', $topicIds)
            )
            ->when(
                $chapterIds->isNotEmpty(),
                fn ($query) => $query->whereIn('chapter_id', $chapterIds)
            )
            ->when(
                ! empty($validated['published'] ?? null),
                fn ($query) => $query->where('is_published', $validated['published'] === 'published')
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? \App\Models\Organization::orderBy('name')->get()
            : collect();

        $topics = Topic::query()
            ->when(
                $user->isSuperAdmin() && $organizationIds->isNotEmpty(),
                fn ($query) => $query->whereIn('organization_id', $organizationIds)
            )
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->orderBy('title')
            ->get();

        $chapters = Chapter::query()
            ->when(
                $user->isSuperAdmin() && $organizationIds->isNotEmpty(),
                fn ($query) => $query->whereHas('topic', fn ($topicQuery) => $topicQuery->whereIn('organization_id', $organizationIds))
            )
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas('topic', fn ($topicQuery) => $topicQuery->where('organization_id', $user->organization_id))
            )
            ->orderBy('title')
            ->get();

        return view(
            'quizzes.index',
            compact('quizzes', 'organizations', 'topics', 'chapters')
        );
    }

    public function create(): View
    {
        [$topics, $chapterOptionsByTopic] = $this->availableTopicChapterLists();
        $selectedTopicId = old('topic_id', $topics->first()?->id);
        $selectedChapterId = old('chapter_id');
        $initialChapterOptions = $selectedTopicId
            ? ($chapterOptionsByTopic[(string) $selectedTopicId] ?? [])
            : [];

        return view(
            'quizzes.create',
            compact(
                'topics',
                'chapterOptionsByTopic',
                'selectedTopicId',
                'selectedChapterId',
                'initialChapterOptions'
            )
        );
    }

    public function store(StoreQuizRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $topic = $request->filled('topic_id')
            ? Topic::findOrFail($request->topic_id)
            : null;
        $chapter = $request->filled('chapter_id')
            ? Chapter::with('topic')->findOrFail(
                $request->chapter_id
            )
            : null;

        $organizationId = $user->isSuperAdmin()
            ? ($request->organization_id
                ?? $topic?->organization_id
                ?? $chapter?->topic->organization_id)
            : $user->organization_id;

        if ($topic) {
            abort_unless(
                $user->isSuperAdmin()
                    || $topic->organization_id === $user->organization_id,
                403
            );

            abort_unless(
                $organizationId === null
                    || $topic->organization_id === $organizationId,
                403
            );
        }

        if ($chapter) {
            abort_unless(
                $user->isSuperAdmin()
                    || $chapter->topic->organization_id === $user->organization_id,
                403
            );

            abort_unless(
                $organizationId === null
                    || $chapter->topic->organization_id === $organizationId,
                403
            );
        }

        if ($topic && $chapter) {
            abort_unless(
                $chapter->topic_id === $topic->id,
                403
            );
        }

        Quiz::create([

            'organization_id' =>
                $organizationId,

            'topic_id' =>
                $topic?->id,

            'chapter_id' =>
                $chapter?->id,

            'title' =>
                $request->title,

            'description' =>
                $request->description,

            'time_limit_minutes' =>
                $request->time_limit_minutes,

            'passing_percentage' =>
                $request->passing_percentage,

            'max_attempts' =>
                $request->max_attempts,

            'is_published' =>
                $request->boolean('is_published'),

            'created_by' =>
                auth()->id(),
        ]);

        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'Quiz created successfully.'
            );
    }

    public function show(Quiz $quiz): View
    {
        $this->authorizeQuiz($quiz);

        $quiz->load([
            'topic',
            'chapter',
            'questions' => fn ($query) => $query->orderBy('quiz_question.sort_order')->orderBy('questions.id'),
            'attempts',
        ]);

        return view('quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz): View
    {
        $this->authorizeQuiz($quiz);

        [$topics, $chapterOptionsByTopic] = $this->availableTopicChapterLists();
        $selectedTopicId = old('topic_id', $quiz->topic_id);
        $selectedChapterId = old('chapter_id', $quiz->chapter_id);
        $initialChapterOptions = $selectedTopicId
            ? ($chapterOptionsByTopic[(string) $selectedTopicId] ?? [])
            : [];

        return view('quizzes.edit', compact('quiz', 'topics', 'chapterOptionsByTopic', 'selectedTopicId', 'selectedChapterId', 'initialChapterOptions'));
    }

    public function update(StoreQuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($quiz);

        [$topic, $chapter, $organizationId] = $this->resolveQuizScope($request);

        $quiz->update([
            'organization_id' => $organizationId,
            'topic_id' => $topic?->id,
            'chapter_id' => $chapter?->id,
            'title' => $request->title,
            'description' => $request->description,
            'time_limit_minutes' => $request->time_limit_minutes,
            'passing_percentage' => $request->passing_percentage,
            'max_attempts' => $request->max_attempts,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Quiz updated successfully.');
    }

    public function togglePublish(Quiz $quiz): RedirectResponse
    {
        $this->authorizeQuiz($quiz);

        $quiz->update([
            'is_published' => !$quiz->is_published,
        ]);

        return back()->with(
            'success',
            $quiz->is_published ? 'Quiz published successfully.' : 'Quiz unpublished successfully.'
        );
    }

    private function availableTopicChapterLists(): array
    {
        $user = auth()->user();
        $topics = Topic::query()
            ->with(['creator', 'organization'])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->orderBy('title')
            ->get();

        $chapters = Chapter::query()
            ->with(['topic.creator', 'topic.organization'])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas(
                    'topic',
                    fn ($topicQuery) => $topicQuery->where('organization_id', $user->organization_id)
                )
            )
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $chapterOptionsByTopic = $chapters
            ->groupBy('topic_id')
            ->map(function ($items, $topicId) {
                return $items->map(function (Chapter $chapter) {
                    return [
                        'value' => $chapter->id,
                        'label' => $chapter->title,
                        'meta' => array_filter([
                            'Topic: ' . ($chapter->topic?->title ?? 'Unknown'),
                            'Created by: ' . ($chapter->topic?->creator?->name ?? 'System'),
                            'Scope: ' . ($chapter->topic?->organization_id ? 'Tenant' : 'Global'),
                            $chapter->topic?->organization?->name ? 'Tenant: ' . $chapter->topic->organization->name : null,
                        ]),
                    ];
                })->values()->all();
            })
            ->all();

        foreach ($topics as $topic) {
            $chapterOptionsByTopic[(string) $topic->id] = $chapterOptionsByTopic[(string) $topic->id] ?? [];
        }

        return [$topics, $chapterOptionsByTopic];
    }

    private function resolveQuizScope(StoreQuizRequest $request): array
    {
        $user = auth()->user();
        $topic = $request->filled('topic_id')
            ? Topic::findOrFail($request->topic_id)
            : null;
        $chapter = $request->filled('chapter_id')
            ? Chapter::with('topic')->findOrFail($request->chapter_id)
            : null;

        $organizationId = $user->isSuperAdmin()
            ? ($topic?->organization_id ?? $chapter?->topic->organization_id)
            : $user->organization_id;

        if ($topic) {
            abort_unless(
                $user->isSuperAdmin()
                    || $topic->organization_id === $user->organization_id,
                403
            );
        }

        if ($chapter) {
            abort_unless(
                $user->isSuperAdmin()
                    || $chapter->topic->organization_id === $user->organization_id,
                403
            );
        }

        if ($topic && $chapter) {
            abort_unless($chapter->topic_id === $topic->id, 403);
        }

        return [$topic, $chapter, $organizationId];
    }

    private function authorizeQuiz(Quiz $quiz): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $quiz->organization_id === $user->organization_id,
            403
        );
    }
}
