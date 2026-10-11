<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Group;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        abort_unless($user->isSuperAdmin() || $user->isAdmin() || $user->isTrainer(), 403);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['draft', 'published'])],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer'],
        ]);

        $search = trim((string) $request->query('search', ''));
        $topicIds = collect($validated['topic_ids'] ?? [])
            ->filter()
            ->map(fn ($topicId) => (int) $topicId)
            ->unique()
            ->values();

        $assignments = Assignment::query()
            ->with(['topic', 'creator', 'groups'])
            ->withCount('submissions')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when(
                $user->isTrainer(),
                fn ($query) => $query->where(function ($assignmentQuery) use ($user) {
                    $assignmentQuery->where('created_by', $user->id)
                        ->orWhereHas('groups.trainers', fn ($trainerQuery) => $trainerQuery->whereKey($user->id));
                })
            )
            ->when($topicIds->isNotEmpty(), fn ($query) => $query->whereIn('topic_id', $topicIds))
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $query->where(function ($nested) use ($search) {
                        $nested->where('title', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhereHas('topic', fn ($topicQuery) => $topicQuery->where('title', 'like', "%{$search}%"));
                    });
                }
            )
            ->when(
                ! empty($validated['status'] ?? null),
                fn ($query) => $query->where('status', $validated['status'])
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $topics = $this->availableTopics($user);

        return view('assignments.index', compact('assignments', 'topics'));
    }

    public function create(): View
    {
        $user = auth()->user();
        abort_unless($user->isSuperAdmin() || $user->isAdmin() || $user->isTrainer(), 403);

        return view('assignments.create', [
            'assignment' => new Assignment(),
            'topics' => $this->availableTopics($user),
            'groups' => $this->availableGroups($user),
            'selectedGroups' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user->isSuperAdmin() || $user->isAdmin() || $user->isTrainer(), 403);

        $data = $request->validate([
            'topic_id' => ['required', 'integer', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'max_marks' => ['required', 'numeric', 'min:1'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'allow_resubmission_until_reviewed' => ['nullable', 'boolean'],
            'group_ids' => ['nullable', 'array'],
            'group_ids.*' => ['integer', 'exists:groups,id'],
        ]);

        $topic = $this->scopeTopic($user, (int) $data['topic_id']);
        $groups = $this->scopeGroupsByIds($user, $data['group_ids'] ?? []);

        $assignment = Assignment::create([
            'organization_id' => $topic->organization_id,
            'topic_id' => $topic->id,
            'created_by' => auth()->id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'max_marks' => $data['max_marks'],
            'status' => $data['status'],
            'allow_resubmission_until_reviewed' => $request->boolean('allow_resubmission_until_reviewed', true),
        ]);

        $assignment->groups()->sync($groups->pluck('id'));

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment): View
    {
        $this->authorizeAssignmentView($assignment);

        $assignment->load([
            'organization:id,name',
            'topic:id,title,organization_id',
            'creator:id,name',
            'groups' => fn ($query) => $query
                ->select('groups.id', 'groups.name')
                ->with(['learners:id,name']),
        ]);

        $submissions = AssignmentSubmission::query()
            ->select('id', 'assignment_id', 'user_id', 'reviewed_by', 'status', 'score', 'submitted_at', 'reviewed_at', 'created_at')
            ->with([
                'learner:id,name',
                'reviewer:id,name',
                'attachments',
            ])
            ->where('assignment_id', $assignment->id)
            ->latest('id')
            ->paginate(12, ['*'], 'submissions')
            ->withQueryString();

        $submissionSummary = AssignmentSubmission::query()
            ->select('user_id', 'status', 'score')
            ->where('assignment_id', $assignment->id)
            ->get();

        $groupCompletion = $assignment->groups->map(function ($group) use ($submissionSummary) {
            $learnerIds = $group->learners->pluck('id');
            $totalLearners = $learnerIds->count();
            $reviewedSubmissions = $submissionSummary
                ->where('status', 'reviewed')
                ->whereIn('user_id', $learnerIds)
                ->count();

            return [
                'group' => $group,
                'total_learners' => $totalLearners,
                'reviewed_submissions' => $reviewedSubmissions,
                'completion_percent' => $totalLearners > 0 ? round(($reviewedSubmissions / $totalLearners) * 100) : 0,
            ];
        });

        $stats = [
            'submission_count' => $submissionSummary->count(),
            'reviewed_count' => $submissionSummary->where('status', 'reviewed')->count(),
            'pending_review_count' => $submissionSummary->where('status', 'submitted')->count(),
            'average_score' => round((float) ($submissionSummary->whereNotNull('score')->avg('score') ?? 0), 2),
        ];

        return view('assignments.show', compact('assignment', 'submissions', 'groupCompletion', 'stats'));
    }

    public function edit(Assignment $assignment): View
    {
        $this->authorizeAssignmentManage($assignment);

        $user = auth()->user();
        $assignment->load('groups');

        return view('assignments.edit', [
            'assignment' => $assignment,
            'topics' => $this->availableTopics($user),
            'groups' => $this->availableGroups($user),
            'selectedGroups' => $assignment->groups->pluck('id'),
        ]);
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignmentManage($assignment);

        $user = auth()->user();
        $data = $request->validate([
            'topic_id' => ['required', 'integer', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'max_marks' => ['required', 'numeric', 'min:1'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'allow_resubmission_until_reviewed' => ['nullable', 'boolean'],
            'group_ids' => ['nullable', 'array'],
            'group_ids.*' => ['integer', 'exists:groups,id'],
        ]);

        $topic = $this->scopeTopic($user, (int) $data['topic_id']);
        $groups = $this->scopeGroupsByIds($user, $data['group_ids'] ?? []);

        $assignment->update([
            'topic_id' => $topic->id,
            'organization_id' => $topic->organization_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'max_marks' => $data['max_marks'],
            'status' => $data['status'],
            'allow_resubmission_until_reviewed' => $request->boolean('allow_resubmission_until_reviewed', true),
        ]);

        $assignment->groups()->sync($groups->pluck('id'));

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignmentManage($assignment);

        if ($assignment->submissions()->exists()) {
            return back()->with('error', 'Assignments with submissions cannot be deleted.');
        }

        $assignment->delete();

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }

    public function togglePublish(Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignmentManage($assignment);

        $assignment->update([
            'status' => $assignment->status === 'published' ? 'draft' : 'published',
        ]);

        return back()->with(
            'success',
            $assignment->status === 'published' ? 'Assignment published successfully.' : 'Assignment returned to draft.'
        );
    }

    private function authorizeAssignmentView(Assignment $assignment): void
    {
        $user = auth()->user();

        abort_unless($user->isSuperAdmin() || $assignment->organization_id === $user->organization_id, 403);

        if ($user->isTrainer()) {
            abort_unless($this->trainerHasAssignmentAccess($user, $assignment), 403);
        }
    }

    private function authorizeAssignmentManage(Assignment $assignment): void
    {
        $user = auth()->user();

        abort_unless($user->isSuperAdmin() || $assignment->organization_id === $user->organization_id, 403);

        if ($user->isTrainer()) {
            abort_unless($this->trainerHasAssignmentAccess($user, $assignment), 403);
        }
    }

    private function availableTopics($user)
    {
        return Topic::query()
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->latest()
            ->get();
    }

    private function availableGroups($user)
    {
        return Group::query()
            ->with('organization')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when(
                $user->isTrainer(),
                fn ($query) => $query->whereHas('trainers', fn ($trainerQuery) => $trainerQuery->whereKey($user->id))
            )
            ->latest()
            ->get();
    }

    private function scopeTopic($user, int $topicId): Topic
    {
        $query = Topic::query()->whereKey($topicId);

        if (! $user->isSuperAdmin()) {
            $query->where('organization_id', $user->organization_id);
        }

        return $query->firstOrFail();
    }

    private function scopeGroupsByIds($user, array $groupIds)
    {
        $groups = Group::query()
            ->whereIn('id', $groupIds)
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when(
                $user->isTrainer(),
                fn ($query) => $query->whereHas('trainers', fn ($trainerQuery) => $trainerQuery->whereKey($user->id))
            )
            ->get();

        if ($groupIds && $groups->count() !== count(array_unique($groupIds))) {
            abort(403);
        }

        return $groups;
    }

    private function trainerHasAssignmentAccess($user, Assignment $assignment): bool
    {
        return $assignment->created_by === $user->id
            || $assignment->groups()->whereHas('trainers', fn ($query) => $query->whereKey($user->id))->exists();
    }
}
