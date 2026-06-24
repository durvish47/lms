<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Enrollment;

class CourseCatalogController extends Controller
{
    public function index()
    {
        $topics = Topic::where(
            'is_published',
            true
        )
        ->where(
            'allow_self_enrollment',
            true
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