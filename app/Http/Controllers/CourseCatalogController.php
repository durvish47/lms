<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Topic;

class CourseCatalogController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $topics = Topic::query()
            ->where('is_published', true)
            ->where('allow_self_enrollment', true)

            // Tenant scope
            ->when(
                !$user->isSuperAdmin(),
                function ($query) use ($user) {
                    $query->where(function ($topicQuery) use ($user) {
                        $topicQuery
                            ->where('organization_id', $user->organization_id)
                            ->orWhereNull('organization_id');
                    });
                }
            )

            // Hide already enrolled courses
            ->whereDoesntHave('enrollments', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })

            ->with([
                'chapters.modules',
                'organization'
            ])

            ->latest()
            ->paginate(12);

        return view(
            'courses.index',
            compact('topics')
        );
    }

    public function enroll(Topic $topic)
    {
        $user = auth()->user();

        abort_unless(
            $topic->is_published &&
            $topic->allow_self_enrollment,
            403
        );

        abort_unless(
            $user->isSuperAdmin()
            || $topic->organization_id === null
            || $topic->organization_id === $user->organization_id,
            403
        );

        Enrollment::firstOrCreate(
            [
                'user_id' => $user->id,
                'topic_id' => $topic->id,
            ],
            [
                'enrolled_by' => $user->id,
                'enrollment_type' => 'self',
                'status' => 'active',
                'enrolled_at' => now(),
            ]
        );

        return redirect()
            ->route('my-learning.index')
            ->with(
                'success',
                'Successfully enrolled.'
            );
    }
}