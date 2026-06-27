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
            'topic_id' => ['nullable', 'integer'],
        ]);

        $search = trim((string) $request->query('search', ''));
        $topicId = $validated['topic_id'] ?? null;

        $assignments = Assignment::query()
            ->with(['topic', 'creator', 'groups'])
            ->withCount('submissions')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when(
                $user->isSuperAdmin() && $topicId,
                fn ($query) => $query->where('topic_id', $topicId)
            )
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
        $this->authorizeAssignment($assignment);

        $assignment->load(['organization', 'topic', 'creator', 'groups.learners']);

        $submissions = AssignmentSubmission::with(['learner', 'reviewer', 'attachments'])
            ->where('assignment_id', $assignment->id)
            ->latest()
            ->paginate(12, ['*'], 'submissions')
            ->withQueryString();

        $submissionSummary = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->get(['user_id', 'status', 'score']);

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
        $this->authorizeAssignment($assignment);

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
        $this->authorizeAssignment($assignment);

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
        $this->authorizeAssignment($assignment);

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
        $this->authorizeAssignment($assignment);

        $assignment->update([
            'status' => $assignment->status === 'published' ? 'draft' : 'published',
        ]);

        return back()->with(
            'success',
            $assignment->status === 'published' ? 'Assignment published successfully.' : 'Assignment returned to draft.'
        );
    }

    private function authorizeAssignment(Assignment $assignment): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin() || $assignment->organization_id === $user->organization_id,
            403
        );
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
            ->get();

        if ($groupIds && $groups->count() !== count(array_unique($groupIds))) {
            abort(403);
        }

        return $groups;
    }
}
