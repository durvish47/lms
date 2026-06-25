<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreQuizRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $quizzes = Quiz::with([
            'topic',
            'chapter',
        ])
        ->when(
            !$user->isSuperAdmin(),
            fn ($query) =>
                $query->where(
                    'organization_id',
                    $user->organization_id
                )
        )
        ->latest()
        ->paginate(12)
        ->withQueryString();

        return view(
            'quizzes.index',
            compact('quizzes')
        );
    }

    public function create(): View
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $topics = Topic::orderBy('title')->get();

            $chapters = Chapter::orderBy('title')->get();

        } else {

            $topics = Topic::where(
                'organization_id',
                $user->organization_id
            )
            ->orderBy('title')
            ->get();

            $chapters = Chapter::whereHas(
                'topic',
                function ($query) use ($user) {
                    $query->where(
                        'organization_id',
                        $user->organization_id
                    );
                }
            )
            ->orderBy('title')
            ->get();
        }

        return view(
            'quizzes.create',
            compact(
                'topics',
                'chapters'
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

        $quiz->load('topic', 'chapter', 'questions', 'attempts');

        return view('quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz): View
    {
        $this->authorizeQuiz($quiz);

        [$topics, $chapters] = $this->availableTopicChapterLists();

        return view('quizzes.edit', compact('quiz', 'topics', 'chapters'));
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

        if ($user->isSuperAdmin()) {
            return [
                Topic::orderBy('title')->get(),
                Chapter::orderBy('title')->get(),
            ];
        }

        return [
            Topic::where('organization_id', $user->organization_id)
                ->orderBy('title')
                ->get(),
            Chapter::whereHas(
                'topic',
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
                ->orderBy('title')
                ->get(),
        ];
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
