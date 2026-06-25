<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Enrollment;

class CourseCatalogController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $topics = Topic::where(
            'is_published',
            true
        )
        ->where(
            'allow_self_enrollment',
            true
        )
        ->when(
            !$user->isSuperAdmin(),
            fn ($query) => $query->where(function ($topicQuery) use ($user) {
                $topicQuery->where(
                    'organization_id',
                    $user->organization_id
                )->orWhereNull('organization_id');
            })
        )
        ->with([
            'chapters.modules'
        ])
        ->latest()
        ->get();

        return view(
            'courses.index',
            compact('topics')
        );
    }

    public function enroll(
        Topic $topic
    ) {
        $user = auth()->user();

        abort_unless(
            $topic->is_published
                && $topic->allow_self_enrollment,
            403
        );

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === null
                || $topic->organization_id === $user->organization_id,
            403
        );

        $exists = Enrollment::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'topic_id',
            $topic->id
        )
        ->exists();

        if (!$exists) {

            Enrollment::create([

                'user_id' => auth()->id(),

                'topic_id' => $topic->id,

                'enrolled_by' => auth()->id(),

                'enrollment_type' => 'self',

                'status' => 'active',

                'enrolled_at' => now(),

            ]);
        }

        return redirect()
            ->route('my-learning.index')
            ->with(
                'success',
                'Successfully enrolled.'
            );
    }
}
