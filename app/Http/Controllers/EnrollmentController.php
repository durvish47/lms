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
        $enrollments = Enrollment::with([
            'user',
            'topic',
            'enrolledBy'
        ])->latest()->get();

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

            $topics = Topic::where(function ($query) use ($user) {

                $query->where(
                    'organization_id',
                    $user->organization_id
                )
                ->orWhereNull('organization_id');

            })->get();
        }

        return view(
            'enrollments.create',
            compact('learners', 'topics')
        );
    }

    public function store(StoreEnrollmentRequest $request)
    {
        $currentUser = auth()->user();

        $type = $currentUser->hasRole('trainer')
            ? 'trainer'
            : 'admin';

        Enrollment::create([
            'user_id' => $request->user_id,
            'topic_id' => $request->topic_id,
            'enrolled_by' => auth()->id(),
            'enrollment_type' => $type,
            'enrolled_at' => now(),
            'status' => 'active',
        ]);
        return redirect()
            ->route('enrollments.index');
    }
}