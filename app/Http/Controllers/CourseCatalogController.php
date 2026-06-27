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
            ->where('organization_id', $user->organization_id)

            ->with([
                'chapters.modules',
                'organization',
                'enrollments' => fn ($query) => $query->where('user_id', $user->id),
            ])

            ->latest()
            ->paginate(12)
            ->withQueryString();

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
            $topic->organization_id === $user->organization_id,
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
