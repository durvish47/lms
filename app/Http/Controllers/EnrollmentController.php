<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Topic;
use App\Models\Enrollment;
use App\Http\Requests\StoreEnrollmentRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $validated = request()->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'topic_ids' => ['nullable', 'array'],
            'topic_ids.*' => ['integer'],
            'status' => ['nullable', Rule::in(['active', 'completed', 'dropped', 'expired'])],
        ]);

        $search = trim((string) request()->query('search', ''));
        $topicIds = collect($validated['topic_ids'] ?? [])
            ->filter()
            ->map(fn ($topicId) => (int) $topicId)
            ->unique()
            ->values();

        $enrollments = Enrollment::with([
            'user',
            'topic',
            'enrolledBy'
        ])
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->whereHas(
                    'topic',
                    fn ($topicQuery) => $topicQuery->where(function ($topicQuery) use ($user) {
                        $topicQuery->whereNull('organization_id')
                            ->orWhere('organization_id', $user->organization_id);
                    })
                )->whereHas(
                    'user',
                    fn ($userQuery) => $userQuery->where(
                        'organization_id',
                        $user->organization_id
                    )
                )
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('topic', fn ($topicQuery) => $topicQuery->where('title', 'like', "%{$search}%"))
                        ->orWhere('enrollment_type', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->when($topicIds->isNotEmpty(), fn ($query) => $query->whereIn('topic_id', $topicIds))
            ->when(
                ! empty($validated['status'] ?? null),
                fn ($query) => $query->where('status', $validated['status'])
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $topics = Topic::query()
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where(function ($topicQuery) use ($user) {
                    $topicQuery->whereNull('organization_id')
                        ->orWhere('organization_id', $user->organization_id);
                })
            )
            ->orderBy('title')
            ->get();

        return view(
            'enrollments.index',
            compact('enrollments', 'topics')
        );
    }

    public function create(): View
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $learners = User::role('learner')->get();

            $topics = Topic::orderBy('title')->get();

        } else {

            $learners = User::role('learner')
                ->where('organization_id', $user->organization_id)
                ->get();

            $topics = Topic::where(function ($query) use ($user) {
                $query->whereNull('organization_id')
                    ->orWhere('organization_id', $user->organization_id);
            })->get();
        }

        return view(
            'enrollments.create',
            compact('learners', 'topics')
        );
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        $currentUser = auth()->user();
        $learner = User::role('learner')->findOrFail(
            $request->user_id
        );
        $topic = Topic::findOrFail($request->topic_id);

        abort_unless(
            $currentUser->isSuperAdmin()
                || (
                    $learner->organization_id === $currentUser->organization_id
                    && (
                        $topic->organization_id === null
                        || $topic->organization_id === $currentUser->organization_id
                    )
                ),
            403
        );

        abort_unless(
            $currentUser->isSuperAdmin()
                || $learner->organization_id === $currentUser->organization_id
                    && (
                        $topic->organization_id === null
                        || $topic->organization_id === $currentUser->organization_id
                    ),
            403
        );

        if ($currentUser->isSuperAdmin()) {
            $type = 'superadmin';
        } elseif ($currentUser->isTrainer()) {
            $type = 'trainer';
        } else {
            $type = 'admin';
        }

        Enrollment::create([
            'user_id' => $learner->id,
            'topic_id' => $topic->id,
            'enrolled_by' => auth()->id(),
            'enrollment_type' => $type,
            'enrolled_at' => now(),
            'status' => 'active',
        ]);
        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }

    public function show(Enrollment $enrollment): View
    {
        $this->authorizeEnrollment($enrollment);

        $enrollment->load('user', 'topic', 'enrolledBy');

        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment): View
    {
        $this->authorizeEnrollment($enrollment);

        return view('enrollments.edit', compact('enrollment'));
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $this->authorizeEnrollment($enrollment);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'completed', 'dropped', 'expired'])],
        ]);

        $enrollment->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('enrollments.show', $enrollment)
            ->with('success', 'Enrollment status updated successfully.');
    }

    private function authorizeEnrollment(Enrollment $enrollment): void
    {
        $user = auth()->user();

        $enrollment->loadMissing('user', 'topic');

        abort_unless(
            $user->isSuperAdmin()
                || (
                    $enrollment->user?->organization_id === $user->organization_id
                    && (
                        $enrollment->topic?->organization_id === null
                        || $enrollment->topic?->organization_id === $user->organization_id
                    )
                ),
            403
        );
    }
}
