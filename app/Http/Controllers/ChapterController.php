<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreChapterRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ChapterController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer'],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $topicIds = collect($validated['topic_ids'] ?? [])
            ->filter()
            ->map(fn ($topicId) => (int) $topicId)
            ->unique()
            ->values();

        $chapters = Chapter::with('topic')
            ->whereHas('topic', function ($topicQuery) use ($user, $topicIds) {
                if (! $user->isSuperAdmin()) {
                    $topicQuery->where('organization_id', $user->organization_id);
                }

                if ($topicIds->isNotEmpty()) {
                    $topicQuery->whereIn('topics.id', $topicIds);
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['published'] ?? null),
                fn ($query) => $query->where('is_published', $validated['published'] === 'published')
            )
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        $topics = Topic::query()
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->orderBy('title')
            ->get();

        return view('chapters.index', compact('chapters', 'topics'));
    }

    public function create(): View
    {
        $user = auth()->user();

        $topics = Topic::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )->orderBy('title')->get();

        $selectedTopicId = old('topic_id', $topics->first()?->id);
        $topicChapters = $selectedTopicId
            ? $this->orderedChaptersForTopic((int) $selectedTopicId)
            : collect();
        $positionOptions = range(1, max(1, $topicChapters->count() + 1));

        return view('chapters.create', compact('topics', 'selectedTopicId', 'topicChapters', 'positionOptions'));
    }

    public function store(StoreChapterRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $topic = Topic::findOrFail($request->topic_id);

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === $user->organization_id,
            403
        );

        DB::transaction(function () use ($request, $topic) {
            $chapter = Chapter::create([
                'topic_id' => $topic->id,
                'title' => $request->title,
                'description' => $request->description,
                'sort_order' => $request->sort_order ?? 1,
                'is_published' => false,
            ]);

            $this->resequenceTopicChapters(
                $topic->id,
                $chapter,
                (int) $request->input('sort_order', 1)
            );
        });

        return redirect()
            ->route('chapters.index')
            ->with('success', 'Chapter created successfully.');
    }

    public function show(Chapter $chapter): View
    {
        $this->authorizeChapter($chapter);

        $chapter->load([
            'topic.organization',
            'modules' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            'quizzes' => fn ($query) => $query->orderBy('title'),
        ]);

        $topicChapters = $this->orderedChaptersForTopic($chapter->topic_id);

        return view('chapters.show', compact('chapter', 'topicChapters'));
    }

    public function edit(Chapter $chapter): View
    {
        $this->authorizeChapter($chapter);

        $topics = $this->availableTopics();
        $topicChapters = $this->orderedChaptersForTopic($chapter->topic_id);
        $positionOptions = range(1, max(1, $topicChapters->count()));

        return view('chapters.edit', compact('chapter', 'topics', 'topicChapters', 'positionOptions'));
    }

    public function update(StoreChapterRequest $request, Chapter $chapter): RedirectResponse
    {
        $this->authorizeChapter($chapter);

        $originalTopicId = $chapter->topic_id;
        $topic = Topic::findOrFail($request->topic_id);
        $this->authorizeTopic($topic);

        DB::transaction(function () use ($request, $chapter, $topic, $originalTopicId) {
            $chapter->update([
                'topic_id' => $topic->id,
                'title' => $request->title,
                'description' => $request->description,
                'sort_order' => $request->sort_order ?? 1,
            ]);

            if ($originalTopicId !== $topic->id) {
                $this->resequenceTopicChapters($originalTopicId);
            }

            $this->resequenceTopicChapters(
                $topic->id,
                $chapter,
                (int) $request->input('sort_order', 1)
            );
        });

        return redirect()
            ->route('chapters.show', $chapter)
            ->with('success', 'Chapter updated successfully.');
    }

    public function togglePublish(Chapter $chapter): RedirectResponse
    {
        $this->authorizeChapter($chapter);

        $chapter->update([
            'is_published' => !$chapter->is_published,
        ]);

        return back()->with(
            'success',
            $chapter->is_published ? 'Chapter published successfully.' : 'Chapter unpublished successfully.'
        );
    }

    private function availableTopics()
    {
        $user = auth()->user();

        return Topic::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where('organization_id', $user->organization_id)
        )->orderBy('title')->get();
    }

    private function orderedChaptersForTopic(int $topicId)
    {
        return Chapter::query()
            ->where('topic_id', $topicId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function resequenceTopicChapters(int $topicId, ?Chapter $chapter = null, ?int $desiredOrder = null): void
    {
        $chapters = Chapter::query()
            ->where('topic_id', $topicId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        if ($chapter && $chapter->topic_id === $topicId) {
            $chapters = $chapters
                ->reject(fn ($item) => $item->id === $chapter->id)
                ->values();

            $position = max(1, min($desiredOrder ?? $chapter->sort_order, $chapters->count() + 1));

            $chapters->splice($position - 1, 0, [$chapter]);
        }

        foreach ($chapters as $index => $item) {
            if ((int) $item->sort_order !== $index + 1) {
                $item->updateQuietly([
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }

    private function authorizeChapter(Chapter $chapter): void
    {
        $chapter->loadMissing('topic');

        $this->authorizeTopic($chapter->topic);
    }

    private function authorizeTopic(Topic $topic): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === $user->organization_id,
            403
        );
    }
}
