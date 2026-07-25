<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentSubmissionAttachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'submitted', 'reviewed', 'overdue'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $status = $validated['status'] ?? null;
        $userId = auth()->id();
        $now = now();

        $assignments = Assignment::query()
            ->with(['topic', 'creator', 'groups', 'submissions' => fn ($query) => $query->where('user_id', $userId)->with('attachments')])
            ->where('status', 'published')
            ->whereHas('groups.learners', fn ($query) => $query->where('users.id', $userId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhereHas('topic', fn ($topicQuery) => $topicQuery->where('title', 'like', "%{$search}%"))
                        ->orWhereHas('creator', fn ($creatorQuery) => $creatorQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status === 'reviewed', fn ($query) => $query->whereHas('submissions', fn ($submissions) => $submissions->where('user_id', $userId)->where('status', 'reviewed')))
            ->when($status === 'submitted', fn ($query) => $query->whereHas('submissions', fn ($submissions) => $submissions->where('user_id', $userId)->where('status', 'submitted'))->where(function ($submittedQuery) use ($now) {
                $submittedQuery->whereNull('due_date')->orWhere('due_date', '>=', $now);
            }))
            ->when($status === 'pending', fn ($query) => $query->where(function ($pendingQuery) use ($userId, $now) {
                $pendingQuery->whereDoesntHave('submissions', fn ($submissions) => $submissions->where('user_id', $userId))
                    ->orWhereHas('submissions', fn ($submissions) => $submissions->where('user_id', $userId)->whereIn('status', ['draft', 'revision_requested']));
            })->where(function ($pendingDateQuery) use ($now) {
                $pendingDateQuery->whereNull('due_date')->orWhere('due_date', '>=', $now);
            }))
            ->when($status === 'overdue', fn ($query) => $query->where('due_date', '<', $now)->where(function ($overdueQuery) use ($userId) {
                $overdueQuery->whereDoesntHave('submissions', fn ($submissions) => $submissions->where('user_id', $userId)->where('status', 'reviewed'))
                    ->orWhereHas('submissions', fn ($submissions) => $submissions->where('user_id', $userId)->whereIn('status', ['draft', 'submitted', 'revision_requested']));
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(function (Assignment $assignment) use ($userId, $now) {
                $submission = $assignment->submissions->first();
                $currentStatus = 'pending';

                if ($submission?->status === 'reviewed') {
                    $currentStatus = 'reviewed';
                } elseif ($assignment->due_date && $assignment->due_date->isPast()) {
                    $currentStatus = 'overdue';
                } elseif ($submission?->status === 'submitted') {
                    $currentStatus = 'submitted';
                } elseif ($submission?->status === 'revision_requested') {
                    $currentStatus = 'pending';
                }

                $assignment->portal_submission = $submission;
                $assignment->portal_status = $currentStatus;
                $assignment->portal_mark_display = $submission && $submission->status === 'reviewed'
                    ? number_format((float) $submission->score, 2) . ' / ' . number_format((float) $assignment->max_marks, 2)
                    : 'Pending review';
                $assignment->portal_due_status = $assignment->due_date
                    ? $assignment->due_date->format('d M Y h:i A')
                    : 'No due date';

                return $assignment;
            });

        return view('my-assignments.index', compact('assignments'));
    }

    public function show(Assignment $assignment): View
    {
        $this->authorizeLearnerAssignment($assignment);

        $assignment->load(['topic', 'creator', 'groups']);
        $submission = $this->currentSubmission($assignment);

        return view('my-assignments.show', compact('assignment', 'submission'));
    }

    public function create(Assignment $assignment): View|RedirectResponse
    {
        $this->authorizeLearnerAssignment($assignment);

        $submission = $this->currentSubmission($assignment);

        if ($submission && $submission->status === 'reviewed') {
            return redirect()
                ->route('my-assignments.show', $assignment)
                ->with('error', 'This assignment has already been reviewed and can no longer be resubmitted.');
        }

        if ($submission && $submission->status === 'submitted' && ! $assignment->allow_resubmission_until_reviewed) {
            return redirect()
                ->route('my-assignments.show', $assignment)
                ->with('error', 'Resubmission is disabled for this assignment.');
        }

        return view('my-assignments.create', compact('assignment', 'submission'));
    }

    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $this->authorizeLearnerAssignment($assignment);

        $submission = $this->currentSubmission($assignment);

        if ($submission && $submission->status === 'reviewed') {
            return back()->with('error', 'This submission has already been reviewed and can no longer be changed.');
        }

        if ($submission && $submission->status === 'submitted' && ! $assignment->allow_resubmission_until_reviewed) {
            return back()->with('error', 'Resubmission is disabled for this assignment.');
        }

        $data = $request->validate([
            'submission_text' => ['nullable', 'string'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $hasText = trim((string) ($data['submission_text'] ?? '')) !== '';
        $hasFiles = $request->hasFile('attachments');

        if (! $hasText && ! $hasFiles) {
            return back()
                ->withErrors(['submission_text' => 'Add submission text or at least one attachment.'])
                ->withInput();
        }

        DB::transaction(function () use ($assignment, $request, $data, $submission) {
            if (! $submission) {
                $submission = AssignmentSubmission::create([
                    'assignment_id' => $assignment->id,
                    'user_id' => auth()->id(),
                ]);
            }

            foreach ($submission->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->path);
                $attachment->delete();
            }

            $submission->update([
                'submission_text' => $data['submission_text'] ?? null,
                'submitted_at' => now(),
                'reviewed_at' => null,
                'reviewed_by' => null,
                'score' => null,
                'is_passed' => false,
                'feedback' => null,
                'status' => 'submitted',
            ]);

            foreach ($request->file('attachments', []) as $file) {
                $path = $file->store("assignments/{$assignment->id}/submissions/".auth()->id(), 'public');

                AssignmentSubmissionAttachment::create([
                    'assignment_submission_id' => $submission->id,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        });

        return redirect()
            ->route('my-assignments.show', $assignment)
            ->with('success', 'Assignment submitted successfully.');
    }

    public function review(Assignment $assignment, AssignmentSubmission $submission): View
    {
        $this->authorizeAssignmentReview($assignment, $submission);

        $submission->load(['learner', 'reviewer', 'attachments']);
        $assignment->load(['topic', 'creator', 'groups']);

        return view('assignment-submissions.show', compact('assignment', 'submission'));
    }

    public function update(Request $request, Assignment $assignment, AssignmentSubmission $submission): RedirectResponse
    {
        $this->authorizeAssignmentReview($assignment, $submission);

        $data = $request->validate([
            'review_outcome' => ['required', Rule::in(['pass', 'fail', 'revision'])],
            'score' => ['nullable', 'numeric', 'min:0', 'max:' . $assignment->max_marks],
            'feedback' => ['nullable', 'string'],
        ]);

        $status = $data['review_outcome'] === 'revision' ? 'revision_requested' : 'reviewed';

        $submission->update([
            'score' => $data['score'] ?? null,
            'is_passed' => $data['review_outcome'] === 'pass',
            'feedback' => $data['feedback'] ?? null,
            'status' => $status,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return redirect()
            ->route('assignments.submissions.review', [$assignment, $submission])
            ->with('success', 'Submission review saved successfully.');
    }

    public function downloadAttachment(Assignment $assignment, AssignmentSubmission $submission, AssignmentSubmissionAttachment $attachment)
    {
        $user = auth()->user();

        if ($user->isLearner()) {
            abort_unless(
                $submission->user_id === $user->id
                    && $assignment->status === 'published'
                    && $assignment->groups()->whereHas('learners', fn ($query) => $query->where('users.id', $user->id))->exists(),
                403
            );
        } else {
            $this->authorizeAssignmentReview($assignment, $submission);
        }

        abort_unless($attachment->assignment_submission_id === $submission->id, 404);

        return Storage::disk('public')->download($attachment->path, $attachment->original_name);
    }

    private function currentSubmission(Assignment $assignment): ?AssignmentSubmission
    {
        return AssignmentSubmission::with('attachments')
            ->where('assignment_id', $assignment->id)
            ->where('user_id', auth()->id())
            ->first();
    }

    private function authorizeLearnerAssignment(Assignment $assignment): void
    {
        abort_unless(auth()->user()->isLearner(), 403);

        abort_unless(
            $assignment->status === 'published'
                && $assignment->groups()->whereHas('learners', fn ($query) => $query->where('users.id', auth()->id()))->exists(),
            403
        );
    }

    private function authorizeAssignmentReview(Assignment $assignment, AssignmentSubmission $submission): void
    {
        $user = auth()->user();
        abort_unless($user->isSuperAdmin() || $user->isAdmin() || $user->isTrainer(), 403);

        abort_unless($submission->assignment_id === $assignment->id, 404);
        abort_unless($user->isSuperAdmin() || $assignment->organization_id === $user->organization_id, 403);

        if ($user->isTrainer()) {
            abort_unless(
                $assignment->created_by === $user->id
                    || $assignment->groups()->whereHas('trainers', fn ($query) => $query->whereKey($user->id))->exists(),
                403
            );
        }
    }
}
