<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Topic;
use App\Models\Enrollment;
use App\Http\Requests\StoreEnrollmentRequest;

class EnrollmentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $enrollments = Enrollment::with([
            'user',
            'topic',
            'enrolledBy'
        ])
        ->when(
            !$user->isSuperAdmin(),
            fn ($query) => $query->whereHas(
                'topic',
                fn ($topicQuery) => $topicQuery->where(
                    'organization_id',
                    $user->organization_id
                )
            )->whereHas(
                'user',
                fn ($userQuery) => $userQuery->where(
                    'organization_id',
                    $user->organization_id
                )
            )
        )
        ->latest()
        ->get();

        return view(
            'enrollments.index',
            compact('enrollments')
        );
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $learners = User::role('learner')->get();

            $topics = Topic::orderBy('title')->get();

        } else {

            $learners = User::role('learner')
                ->where('organization_id', $user->organization_id)
                ->get();

            $topics = Topic::where(
                'organization_id',
                $user->organization_id
            )->get();
        }

        return view(
            'enrollments.create',
            compact('learners', 'topics')
        );
    }

    public function store(StoreEnrollmentRequest $request)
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
                    && $topic->organization_id === $currentUser->organization_id
                ),
            403
        );

        abort_unless(
            $currentUser->isSuperAdmin()
                || $learner->organization_id === $topic->organization_id,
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
            ->route('enrollments.index');
    }
}
