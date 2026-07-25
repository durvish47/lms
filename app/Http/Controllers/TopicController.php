<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Quiz;
use App\Models\Organization;
use App\Http\Requests\StoreTopicRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_ids' => ['nullable', 'array'],
            'organization_ids.*' => ['integer'],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
            'self_enrollment' => ['nullable', Rule::in(['enabled', 'disabled'])],
        ]);

        $organizationIds = collect($validated['organization_ids'] ?? [])
            ->filter()
            ->map(fn ($organizationId) => (int) $organizationId)
            ->unique()
            ->values();

        $search = trim((string) $request->query('search', ''));

        $topics = Topic::query()
            ->when($user->isSuperAdmin() && $organizationIds->isNotEmpty(), fn ($query) => $query->where(function ($topicQuery) use ($organizationIds) {
                $topicQuery->whereNull('organization_id')
                    ->orWhereIn('organization_id', $organizationIds);
            }))
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where(function ($topicQuery) use ($user) {
                    $topicQuery->whereNull('organization_id')
                        ->orWhere('organization_id', $user->organization_id);
                })
            )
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
            ->when(
                ! empty($validated['self_enrollment'] ?? null),
                fn ($query) => $query->where('allow_self_enrollment', $validated['self_enrollment'] === 'enabled')
            )
        ->latest()
        ->paginate(15)
        ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view('topics.index', compact('topics', 'organizations'));
    }

    public function create(): View
    {
        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : collect();

        return view(
            'topics.create',
            compact('organizations')
        );
    }

    public function store(StoreTopicRequest $request): RedirectResponse
    {
        $user = auth()->user();

        Topic::create([
            'title' => $request->title,
            'description' => $request->description,
            'organization_id' => $user->isSuperAdmin()
                ? ($request->organization_id ?: null)
                : $user->organization_id,
            'created_by' => auth()->id(),
            'is_published' => false,
            'allow_self_enrollment'
            => $request->boolean(
                'allow_self_enrollment'
            ),
        ]);

        return redirect()
            ->route('topics.index')
            ->with('success', 'Topic created successfully.');
    }

    public function show(Topic $topic): View
    {
        $this->authorizeTopicAccess($topic);

        $topic->load([
            'organization:id,name',
            'creator:id,name',
            'finalAssessmentQuiz:id,topic_id,chapter_id,title,is_published',
            'chapters' => fn ($query) => $query
                ->select('chapters.id', 'chapters.topic_id', 'chapters.title', 'chapters.description', 'chapters.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'chapters.modules' => fn ($query) => $query
                ->select('modules.id', 'modules.chapter_id', 'modules.title', 'modules.content', 'modules.content_type', 'modules.sort_order')
                ->orderBy('sort_order')
                ->orderBy('id'),
            'chapters.quizzes' => fn ($query) => $query
                ->select('quizzes.id', 'quizzes.chapter_id', 'quizzes.title')
                ->orderBy('title'),
            'quizzes' => fn ($query) => $query
                ->select('quizzes.id', 'quizzes.topic_id', 'quizzes.chapter_id', 'quizzes.title')
                ->orderBy('title'),
        ]);

        return view('topics.show', compact('topic'));
    }

    public function edit(Topic $topic): View
    {
        $this->authorizeTopicManage($topic);

        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where('id', $user->organization_id)->get();

        $finalAssessmentQuizOptions = $this->finalAssessmentQuizOptions($topic);

        return view('topics.edit', compact('topic', 'organizations', 'finalAssessmentQuizOptions'));
    }

    public function update(StoreTopicRequest $request, Topic $topic): RedirectResponse
    {
        $this->authorizeTopicManage($topic);

        $user = auth()->user();
        $organizationId = $topic->organization_id;

        if ($user->isSuperAdmin()) {
            $organizationId = $request->organization_id ?: null;
        }

        $finalAssessmentQuizId = $request->filled('final_assessment_quiz_id')
            ? (int) $request->final_assessment_quiz_id
            : null;

        if ($finalAssessmentQuizId !== null) {
            $finalAssessmentQuiz = Quiz::query()
                ->whereKey($finalAssessmentQuizId)
                ->where('topic_id', $topic->id)
                ->whereNull('chapter_id')
                ->firstOrFail();

            abort_unless(
                $user->isSuperAdmin()
                    || $finalAssessmentQuiz->organization_id === $user->organization_id,
                403
            );
        }

        $topic->update([
            'title' => $request->title,
            'description' => $request->description,
            'organization_id' => $organizationId,
            'allow_self_enrollment' => $request->boolean('allow_self_enrollment'),
            'final_assessment_quiz_id' => $finalAssessmentQuizId,
        ]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('success', 'Topic updated successfully.');
    }

    public function togglePublish(Topic $topic): RedirectResponse
    {
        $this->authorizeTopicManage($topic);

        if (! $topic->is_published && ! $topic->canBePublished()) {
            return back()->with(
                'error',
                'Add at least 1 chapter, 1 module, and a final assessment quiz with MCQ questions before publishing.'
            );
        }

        $topic->update([
            'is_published' => !$topic->is_published,
        ]);

        return back()->with(
            'success',
            $topic->is_published ? 'Topic published successfully.' : 'Topic unpublished successfully.'
        );
    }

    private function authorizeTopicAccess(Topic $topic): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === null
                || $topic->organization_id === $user->organization_id,
            403
        );
    }

    private function authorizeTopicManage(Topic $topic): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
            || $topic->organization_id === $user->organization_id,
            403
        );
    }

    private function finalAssessmentQuizOptions(Topic $topic): array
    {
        $topic->loadMissing([
            'quizzes' => fn ($query) => $query
                ->select('quizzes.id', 'quizzes.topic_id', 'quizzes.chapter_id', 'quizzes.title', 'quizzes.is_published')
                ->whereNull('chapter_id')
                ->withCount('questions')
                ->orderBy('title'),
            'finalAssessmentQuiz:id,topic_id,chapter_id,title,is_published',
        ]);

        return $topic->quizzes
            ->whereNull('chapter_id')
            ->map(function (Quiz $quiz) {
                return [
                    'value' => $quiz->id,
                    'label' => $quiz->title,
                    'meta' => array_filter([
                        'Topic-level quiz',
                        'Questions: ' . $quiz->questions_count,
                        $quiz->is_published ? 'Published' : 'Draft',
                    ]),
                ];
            })
            ->values()
            ->all();
    }
}
