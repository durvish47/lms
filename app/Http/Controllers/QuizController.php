<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreQuizRequest;

class QuizController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $quizzes = Quiz::with([
            'topic',
            'chapter',
        ])
        ->when(
            !$user->isSuperAdmin(),
            fn ($query) =>
                $query->where(
                    'organization_id',
                    $user->organization_id
                )
        )
        ->latest()
        ->get();

        return view(
            'quizzes.index',
            compact('quizzes')
        );
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $topics = Topic::orderBy('title')->get();

            $chapters = Chapter::orderBy('title')->get();

        } else {

            $topics = Topic::where(
                'organization_id',
                $user->organization_id
            )
            ->orderBy('title')
            ->get();

            $chapters = Chapter::whereHas(
                'topic',
                function ($query) use ($user) {
                    $query->where(
                        'organization_id',
                        $user->organization_id
                    );
                }
            )
            ->orderBy('title')
            ->get();
        }

        return view(
            'quizzes.create',
            compact(
                'topics',
                'chapters'
            )
        );
    }

    public function store(StoreQuizRequest $request)
    {
        Quiz::create([

            'organization_id' =>
                auth()->user()->organization_id,

            'topic_id' =>
                $request->topic_id,

            'chapter_id' =>
                $request->chapter_id,

            'title' =>
                $request->title,

            'description' =>
                $request->description,

            'time_limit_minutes' =>
                $request->time_limit_minutes,

            'passing_percentage' =>
                $request->passing_percentage,

            'max_attempts' =>
                $request->max_attempts,

            'is_published' =>
                $request->boolean('is_published'),

            'created_by' =>
                auth()->id(),
        ]);

        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'Quiz created successfully.'
            );
    }
}