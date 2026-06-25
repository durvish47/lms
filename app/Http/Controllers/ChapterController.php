<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreChapterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $chapters = Chapter::with('topic')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->whereHas(
                    'topic',
                    fn ($topicQuery) => $topicQuery->where(
                        'organization_id',
                        $user->organization_id
                    )
                )
            )
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        return view('chapters.index', compact('chapters'));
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
        )
        ->get();

        return view('chapters.create', compact('topics'));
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

        Chapter::create([
            'topic_id' => $topic->id,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 1,
            'is_published' => false,
        ]);

        return redirect()
            ->route('chapters.index')
            ->with('success', 'Chapter created successfully.');
    }

    public function show(Chapter $chapter): View
    {
        $this->authorizeChapter($chapter);

        $chapter->load('topic.organization', 'modules', 'quizzes');

        return view('chapters.show', compact('chapter'));
    }

    public function edit(Chapter $chapter): View
    {
        $this->authorizeChapter($chapter);

        $topics = $this->availableTopics();

        return view('chapters.edit', compact('chapter', 'topics'));
    }

    public function update(StoreChapterRequest $request, Chapter $chapter): RedirectResponse
    {
        $this->authorizeChapter($chapter);

        $topic = Topic::findOrFail($request->topic_id);
        $this->authorizeTopic($topic);

        $chapter->update([
            'topic_id' => $topic->id,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 1,
        ]);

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
        )->get();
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
