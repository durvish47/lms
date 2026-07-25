<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Chapter;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Organization;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ActivityFeedService
{
    public function records(User $user, array $filters = [], ?int $limit = null): Collection
    {
        $records = collect();

        if ($user->isSuperAdmin()) {
            $records = $records->merge($this->organizationRecords());
            $records = $records->merge($this->organizationAdminRecords());
        }

        $records = $records
            ->merge($this->trainerRecords($user))
            ->merge($this->learnerRecords($user))
            ->merge($this->topicRecords($user))
            ->merge($this->chapterRecords($user))
            ->merge($this->moduleRecords($user))
            ->merge($this->quizRecords($user))
            ->merge($this->assignmentRecords($user))
            ->merge($this->enrollmentRecords($user))
            ->merge($this->quizAttemptRecords($user))
            ->merge($this->assignmentSubmissionRecords($user));

        $records = $this->applyFilters($records, $filters);

        return $records
            ->sortByDesc('occurred_at')
            ->values()
            ->when($limit !== null, fn ($collection) => $collection->take($limit)->values());
    }

    public function options(User $user): array
    {
        $records = $this->records($user, [], 300);

        $authors = $records
            ->filter(fn (array $record) => filled($record['author_id'] ?? null))
            ->unique('author_id')
            ->sortBy('author_name')
            ->map(fn (array $record) => [
                'value' => $record['author_id'],
                'label' => $record['author_name'],
                'meta' => array_filter([
                    ucfirst($record['author_role'] ?? 'user'),
                    $record['organization_name'] ?? null,
                ]),
                'searchable' => implode(' ', array_filter([
                    $record['author_name'] ?? '',
                    $record['author_role'] ?? '',
                    $record['organization_name'] ?? '',
                ])),
            ])
            ->values();

        $organizations = $user->isSuperAdmin()
            ? Organization::query()
                ->orderBy('name')
                ->get()
                ->map(fn (Organization $organization) => [
                    'value' => $organization->id,
                    'label' => $organization->name,
                    'meta' => array_filter([$organization->status]),
                    'searchable' => implode(' ', array_filter([
                        $organization->name,
                        $organization->slug,
                        $organization->status,
                    ])),
                ])
                ->values()
            : collect();

        return [
            'authors' => $authors,
            'organizations' => $organizations,
            'activityTypes' => collect($this->activityTypeOptions()),
            'days' => collect($this->dayOptions()),
        ];
    }

    private function applyFilters(Collection $records, array $filters): Collection
    {
        $search = mb_strtolower(trim((string) ($filters['search'] ?? '')));
        $typeIds = collect($filters['activity_types'] ?? [])
            ->filter()
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all();
        $authorIds = collect($filters['author_ids'] ?? [])
            ->filter()
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values()
            ->all();
        $organizationIds = collect($filters['organization_ids'] ?? [])
            ->filter()
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values()
            ->all();
        $days = collect($filters['days'] ?? [])
            ->filter()
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all();
        $dateFrom = filled($filters['date_from'] ?? null)
            ? Carbon::parse($filters['date_from'])->startOfDay()
            : null;
        $dateTo = filled($filters['date_to'] ?? null)
            ? Carbon::parse($filters['date_to'])->endOfDay()
            : null;

        return $records->filter(function (array $record) use ($search, $typeIds, $authorIds, $organizationIds, $days, $dateFrom, $dateTo) {
            if ($search !== '') {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $record['title'] ?? '',
                    $record['description'] ?? '',
                    $record['author_name'] ?? '',
                    $record['organization_name'] ?? '',
                    $record['type_label'] ?? '',
                ])));

                if (! str_contains($haystack, $search)) {
                    return false;
                }
            }

            if ($typeIds && ! in_array((string) ($record['type'] ?? ''), $typeIds, true)) {
                return false;
            }

            if ($authorIds && ! in_array((int) ($record['author_id'] ?? 0), $authorIds, true)) {
                return false;
            }

            if ($organizationIds && ! in_array((int) ($record['organization_id'] ?? 0), $organizationIds, true)) {
                return false;
            }

            if ($days && ! in_array((string) ($record['day'] ?? ''), $days, true)) {
                return false;
            }

            if ($dateFrom && $record['occurred_at']->lt($dateFrom)) {
                return false;
            }

            if ($dateTo && $record['occurred_at']->gt($dateTo)) {
                return false;
            }

            return true;
        })->values();
    }

    private function organizationRecords(): Collection
    {
        return Organization::query()
            ->select('id', 'name', 'slug', 'status', 'created_at', 'updated_at')
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (Organization $organization) {
                $title = match ($organization->status) {
                    'pending' => 'Organization request submitted',
                    'inactive' => 'Organization disabled',
                    default => 'Organization active',
                };

                return $this->record([
                    'type' => 'organization',
                    'type_label' => 'Organization',
                    'title' => $title,
                    'description' => $organization->name . ' was last updated recently.',
                    'href' => route('organizations.show', $organization),
                    'organization_id' => $organization->id,
                    'organization_name' => $organization->name,
                    'author_id' => null,
                    'author_name' => 'System',
                    'author_role' => 'system',
                    'tone' => 'slate',
                    'occurred_at' => $organization->updated_at ?? $organization->created_at,
                ]);
            });
    }

    private function organizationAdminRecords(): Collection
    {
        return User::role('admin')
            ->with('organization:id,name')
            ->select('id', 'name', 'organization_id', 'is_active', 'created_at', 'updated_at')
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (User $admin) {
                return $this->record([
                    'type' => 'admin',
                    'type_label' => 'Organization Admin',
                    'title' => $admin->is_active ? 'Admin account active' : 'Admin account deactivated',
                    'description' => $admin->name . ' is assigned to ' . ($admin->organization?->name ?? 'an organization') . '.',
                    'href' => route('organization-admins.show', $admin),
                    'organization_id' => $admin->organization_id,
                    'organization_name' => $admin->organization?->name,
                    'author_id' => $admin->id,
                    'author_name' => $admin->name,
                    'author_role' => 'admin',
                    'tone' => $admin->is_active ? 'emerald' : 'amber',
                    'occurred_at' => $admin->updated_at ?? $admin->created_at,
                ]);
            });
    }

    private function trainerRecords(User $user): Collection
    {
        return User::role('trainer')
            ->with('organization:id,name')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->select('id', 'name', 'organization_id', 'is_active', 'created_at', 'updated_at')
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (User $trainer) {
                return $this->record([
                    'type' => 'trainer',
                    'type_label' => 'Trainer',
                    'title' => $trainer->is_active ? 'Trainer account active' : 'Trainer account deactivated',
                    'description' => $trainer->name . ' is assigned to ' . ($trainer->organization?->name ?? 'an organization') . '.',
                    'href' => route('trainers.show', $trainer),
                    'organization_id' => $trainer->organization_id,
                    'organization_name' => $trainer->organization?->name,
                    'author_id' => $trainer->id,
                    'author_name' => $trainer->name,
                    'author_role' => 'trainer',
                    'tone' => $trainer->is_active ? 'cyan' : 'amber',
                    'occurred_at' => $trainer->updated_at ?? $trainer->created_at,
                ]);
            });
    }

    private function learnerRecords(User $user): Collection
    {
        return User::role('learner')
            ->with('organization:id,name')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->select('id', 'name', 'organization_id', 'is_active', 'created_at', 'updated_at')
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (User $learner) {
                return $this->record([
                    'type' => 'learner',
                    'type_label' => 'Learner',
                    'title' => $learner->is_active ? 'Learner account active' : 'Learner account deactivated',
                    'description' => $learner->name . ' is enrolled under ' . ($learner->organization?->name ?? 'a global learner account') . '.',
                    'href' => route('learners.show', $learner),
                    'organization_id' => $learner->organization_id,
                    'organization_name' => $learner->organization?->name,
                    'author_id' => $learner->id,
                    'author_name' => $learner->name,
                    'author_role' => 'learner',
                    'tone' => $learner->is_active ? 'emerald' : 'amber',
                    'occurred_at' => $learner->updated_at ?? $learner->created_at,
                ]);
            });
    }

    private function topicRecords(User $user): Collection
    {
        return Topic::query()
            ->with(['organization:id,name', 'creator:id,name'])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where(function ($topicQuery) use ($user) {
                    $topicQuery->whereNull('organization_id')
                        ->orWhere('organization_id', $user->organization_id);
                })
            )
            ->select('id', 'title', 'organization_id', 'created_by', 'is_published', 'created_at', 'updated_at')
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (Topic $topic) {
                return $this->record([
                    'type' => 'topic',
                    'type_label' => 'Topic',
                    'title' => $topic->is_published ? 'Topic published' : 'Topic updated',
                    'description' => $topic->title . ' belongs to ' . ($topic->organization?->name ?? 'the platform') . '.',
                    'href' => route('topics.show', $topic),
                    'organization_id' => $topic->organization_id,
                    'organization_name' => $topic->organization?->name,
                    'author_id' => $topic->created_by,
                    'author_name' => $topic->creator?->name,
                    'author_role' => 'creator',
                    'tone' => $topic->is_published ? 'emerald' : 'amber',
                    'occurred_at' => $topic->updated_at ?? $topic->created_at,
                ]);
            });
    }

    private function chapterRecords(User $user): Collection
    {
        return Chapter::query()
            ->select('chapters.id', 'chapters.topic_id', 'chapters.title', 'chapters.is_published', 'chapters.created_at', 'chapters.updated_at', 'topics.organization_id')
            ->join('topics', 'topics.id', '=', 'chapters.topic_id')
            ->with('topic:id,title,organization_id')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('topics.organization_id', $user->organization_id)
            )
            ->latest('chapters.updated_at')
            ->take(8)
            ->get()
            ->map(function (Chapter $chapter) {
                return $this->record([
                    'type' => 'chapter',
                    'type_label' => 'Chapter',
                    'title' => $chapter->is_published ? 'Chapter published' : 'Chapter updated',
                    'description' => $chapter->title . ' sits inside ' . ($chapter->topic?->title ?? 'a topic') . '.',
                    'href' => route('chapters.show', $chapter),
                    'organization_id' => $chapter->topic?->organization_id,
                    'organization_name' => $chapter->topic?->organization?->name,
                    'author_id' => null,
                    'author_name' => 'System',
                    'author_role' => 'system',
                    'tone' => $chapter->is_published ? 'emerald' : 'amber',
                    'occurred_at' => $chapter->updated_at ?? $chapter->created_at,
                ]);
            });
    }

    private function moduleRecords(User $user): Collection
    {
        return Module::query()
            ->select('modules.id', 'modules.chapter_id', 'modules.title', 'modules.is_published', 'modules.created_at', 'modules.updated_at', 'topics.organization_id')
            ->join('chapters', 'chapters.id', '=', 'modules.chapter_id')
            ->join('topics', 'topics.id', '=', 'chapters.topic_id')
            ->with('chapter.topic:id,title,organization_id')
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('topics.organization_id', $user->organization_id)
            )
            ->latest('modules.updated_at')
            ->take(8)
            ->get()
            ->map(function (Module $module) {
                return $this->record([
                    'type' => 'module',
                    'type_label' => 'Module',
                    'title' => $module->is_published ? 'Module published' : 'Module updated',
                    'description' => $module->title . ' lives in ' . ($module->chapter?->topic?->title ?? 'a chapter') . '.',
                    'href' => route('modules.show', $module),
                    'organization_id' => $module->chapter?->topic?->organization_id,
                    'organization_name' => $module->chapter?->topic?->organization?->name,
                    'author_id' => null,
                    'author_name' => 'System',
                    'author_role' => 'system',
                    'tone' => $module->is_published ? 'emerald' : 'cyan',
                    'occurred_at' => $module->updated_at ?? $module->created_at,
                ]);
            });
    }

    private function quizRecords(User $user): Collection
    {
        return Quiz::query()
            ->select('quizzes.id', 'quizzes.title', 'quizzes.organization_id', 'quizzes.topic_id', 'quizzes.created_by', 'quizzes.is_published', 'quizzes.created_at', 'quizzes.updated_at', 'topics.organization_id as topic_org_id')
            ->join('topics', 'topics.id', '=', 'quizzes.topic_id')
            ->with(['topic:id,title,organization_id', 'creator:id,name'])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('topics.organization_id', $user->organization_id)
            )
            ->latest('quizzes.updated_at')
            ->take(8)
            ->get()
            ->map(function (Quiz $quiz) {
                return $this->record([
                    'type' => 'quiz',
                    'type_label' => 'Quiz',
                    'title' => $quiz->is_published ? 'Quiz published' : 'Quiz updated',
                    'description' => $quiz->title . ' is linked to ' . ($quiz->topic?->title ?? 'a topic') . '.',
                    'href' => route('quizzes.show', $quiz),
                    'organization_id' => $quiz->topic?->organization_id ?? $quiz->organization_id,
                    'organization_name' => $quiz->topic?->organization?->name,
                    'author_id' => $quiz->created_by,
                    'author_name' => $quiz->creator?->name,
                    'author_role' => 'creator',
                    'tone' => $quiz->is_published ? 'violet' : 'amber',
                    'occurred_at' => $quiz->updated_at ?? $quiz->created_at,
                ]);
            });
    }

    private function assignmentRecords(User $user): Collection
    {
        return Assignment::query()
            ->select('assignments.id', 'assignments.title', 'assignments.organization_id', 'assignments.topic_id', 'assignments.created_by', 'assignments.status', 'assignments.created_at', 'assignments.updated_at', 'topics.organization_id as topic_org_id')
            ->join('topics', 'topics.id', '=', 'assignments.topic_id')
            ->with(['topic:id,title,organization_id', 'creator:id,name'])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('topics.organization_id', $user->organization_id)
            )
            ->latest('assignments.updated_at')
            ->take(8)
            ->get()
            ->map(function (Assignment $assignment) {
                return $this->record([
                    'type' => 'assignment',
                    'type_label' => 'Assignment',
                    'title' => $assignment->status === 'published' ? 'Assignment published' : 'Assignment updated',
                    'description' => $assignment->title . ' is currently ' . $assignment->status . '.',
                    'href' => route('assignments.show', $assignment),
                    'organization_id' => $assignment->topic?->organization_id ?? $assignment->organization_id,
                    'organization_name' => $assignment->topic?->organization?->name,
                    'author_id' => $assignment->created_by,
                    'author_name' => $assignment->creator?->name,
                    'author_role' => 'creator',
                    'tone' => $assignment->status === 'published' ? 'emerald' : 'amber',
                    'occurred_at' => $assignment->updated_at ?? $assignment->created_at,
                ]);
            });
    }

    private function enrollmentRecords(User $user): Collection
    {
        return Enrollment::query()
            ->select('id', 'user_id', 'topic_id', 'enrolled_by', 'status', 'created_at', 'updated_at')
            ->with([
                'user:id,name,organization_id',
                'topic:id,title,organization_id',
                'enrolledBy:id,name',
            ])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas('topic', fn ($topicQuery) => $topicQuery->where('organization_id', $user->organization_id))
            )
            ->latest('updated_at')
            ->take(8)
            ->get()
            ->map(function (Enrollment $enrollment) {
                return $this->record([
                    'type' => 'enrollment',
                    'type_label' => 'Enrollment',
                    'title' => $enrollment->status === 'completed' ? 'Enrollment completed' : 'Enrollment updated',
                    'description' => ($enrollment->user?->name ?? 'A learner') . ' is learning ' . ($enrollment->topic?->title ?? 'a topic') . '.',
                    'href' => route('enrollments.show', $enrollment),
                    'organization_id' => $enrollment->topic?->organization_id,
                    'organization_name' => $enrollment->topic?->organization?->name,
                    'author_id' => $enrollment->enrolled_by,
                    'author_name' => $enrollment->enrolledBy?->name ?? $enrollment->user?->name,
                    'author_role' => 'actor',
                    'tone' => $enrollment->status === 'completed' ? 'emerald' : 'cyan',
                    'occurred_at' => $enrollment->updated_at ?? $enrollment->created_at,
                ]);
            });
    }

    private function quizAttemptRecords(User $user): Collection
    {
        return QuizAttempt::query()
            ->select('id', 'quiz_id', 'user_id', 'score_percentage', 'is_passed', 'submitted_at', 'created_at', 'updated_at')
            ->with([
                'quiz:id,title,topic_id',
                'quiz.topic:id,title,organization_id',
                'user:id,name,organization_id',
            ])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas('quiz.topic', fn ($topicQuery) => $topicQuery->where('organization_id', $user->organization_id))
            )
            ->latest('submitted_at')
            ->take(8)
            ->get()
            ->map(function (QuizAttempt $attempt) {
                return $this->record([
                    'type' => 'quiz_attempt',
                    'type_label' => 'Quiz Attempt',
                    'title' => $attempt->is_passed ? 'Quiz attempt passed' : 'Quiz attempt failed',
                    'description' => ($attempt->user?->name ?? 'A learner') . ' scored ' . number_format((float) $attempt->score_percentage, 2) . '% on ' . ($attempt->quiz?->title ?? 'a quiz') . '.',
                    'href' => route('learners.show', $attempt->user_id),
                    'organization_id' => $attempt->quiz?->topic?->organization_id,
                    'organization_name' => $attempt->quiz?->topic?->organization?->name,
                    'author_id' => $attempt->user_id,
                    'author_name' => $attempt->user?->name,
                    'author_role' => 'learner',
                    'tone' => $attempt->is_passed ? 'emerald' : 'amber',
                    'occurred_at' => $attempt->submitted_at ?? $attempt->updated_at ?? $attempt->created_at,
                ]);
            });
    }

    private function assignmentSubmissionRecords(User $user): Collection
    {
        $submissions = AssignmentSubmission::query()
            ->select('id', 'assignment_id', 'user_id', 'status', 'score', 'submitted_at', 'reviewed_at', 'reviewed_by', 'updated_at', 'created_at')
            ->with([
                'assignment:id,title,topic_id,organization_id',
                'assignment.topic:id,title,organization_id',
                'learner:id,name,organization_id',
                'reviewer:id,name',
            ])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas('assignment.topic', fn ($topicQuery) => $topicQuery->where('organization_id', $user->organization_id))
            )
            ->latest('submitted_at')
            ->take(8)
            ->get();

        return $submissions
            ->flatMap(function (AssignmentSubmission $submission) {
                $records = collect();

                $records->push($this->record([
                    'type' => 'assignment_submission',
                    'type_label' => 'Assignment Submission',
                    'title' => 'Assignment submitted',
                    'description' => ($submission->learner?->name ?? 'A learner') . ' submitted ' . ($submission->assignment?->title ?? 'an assignment') . '.',
                    'href' => route('assignments.submissions.review', [$submission->assignment_id, $submission->id]),
                    'organization_id' => $submission->assignment?->topic?->organization_id ?? $submission->assignment?->organization_id,
                    'organization_name' => $submission->assignment?->topic?->organization?->name,
                    'author_id' => $submission->user_id,
                    'author_name' => $submission->learner?->name,
                    'author_role' => 'learner',
                    'tone' => 'cyan',
                    'occurred_at' => $submission->submitted_at ?? $submission->updated_at ?? $submission->created_at,
                ]));

                if ($submission->reviewed_at) {
                    $records->push($this->record([
                        'type' => 'assignment_review',
                        'type_label' => 'Assignment Review',
                        'title' => 'Assignment reviewed',
                        'description' => ($submission->reviewer?->name ?? 'A reviewer') . ' reviewed ' . ($submission->assignment?->title ?? 'an assignment') . '.',
                        'href' => route('assignments.submissions.review', [$submission->assignment_id, $submission->id]),
                        'organization_id' => $submission->assignment?->topic?->organization_id ?? $submission->assignment?->organization_id,
                        'organization_name' => $submission->assignment?->topic?->organization?->name,
                        'author_id' => $submission->reviewed_by,
                        'author_name' => $submission->reviewer?->name,
                        'author_role' => 'reviewer',
                        'tone' => 'emerald',
                        'occurred_at' => $submission->reviewed_at,
                    ]));
                }

                return $records;
            });
    }

    private function record(array $record): array
    {
        $occurredAt = $record['occurred_at'] instanceof Carbon
            ? $record['occurred_at']
            : Carbon::parse($record['occurred_at']);

        $iconMap = [
            'organization' => 'organization',
            'admin' => 'users',
            'trainer' => 'users',
            'learner' => 'learning',
            'topic' => 'topic',
            'chapter' => 'chapter',
            'module' => 'module',
            'quiz' => 'quiz',
            'assignment' => 'assignment',
            'enrollment' => 'learning',
            'quiz_attempt' => 'target',
            'assignment_submission' => 'assignment',
            'assignment_review' => 'assignment',
        ];

        return array_merge($record, [
            'icon' => $record['icon'] ?? ($iconMap[$record['type']] ?? 'clock'),
            'day' => $occurredAt->format('l'),
            'occurred_at' => $occurredAt,
        ]);
    }

    private function activityTypeOptions(): array
    {
        return [
            ['value' => 'organization', 'label' => 'Organization'],
            ['value' => 'admin', 'label' => 'Organization Admin'],
            ['value' => 'trainer', 'label' => 'Trainer'],
            ['value' => 'learner', 'label' => 'Learner'],
            ['value' => 'topic', 'label' => 'Topic'],
            ['value' => 'chapter', 'label' => 'Chapter'],
            ['value' => 'module', 'label' => 'Module'],
            ['value' => 'quiz', 'label' => 'Quiz'],
            ['value' => 'assignment', 'label' => 'Assignment'],
            ['value' => 'enrollment', 'label' => 'Enrollment'],
            ['value' => 'quiz_attempt', 'label' => 'Quiz Attempt'],
            ['value' => 'assignment_submission', 'label' => 'Assignment Submission'],
            ['value' => 'assignment_review', 'label' => 'Assignment Review'],
        ];
    }

    private function dayOptions(): array
    {
        return [
            ['value' => 'Monday', 'label' => 'Monday'],
            ['value' => 'Tuesday', 'label' => 'Tuesday'],
            ['value' => 'Wednesday', 'label' => 'Wednesday'],
            ['value' => 'Thursday', 'label' => 'Thursday'],
            ['value' => 'Friday', 'label' => 'Friday'],
            ['value' => 'Saturday', 'label' => 'Saturday'],
            ['value' => 'Sunday', 'label' => 'Sunday'],
        ];
    }
}
