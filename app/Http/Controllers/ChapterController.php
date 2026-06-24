<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreChapterRequest;

class ChapterController extends Controller
{
    public function index()
    {
        $chapters = Chapter::with('topic')
            ->orderBy('sort_order')
            ->get();

        return view('chapters.index', compact('chapters'));
    }

    public function create()
    {
        $user = auth()->user();

        $topics = Topic::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )
        ->get();

        return view('chapters.create', compact('topics'));
    }

    public function store(StoreChapterRequest $request)
    {
        Chapter::create([
            'topic_id' => $request->topic_id,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 1,
            'is_published' => false,
        ]);

        return redirect()->route('chapters.index');
    }
}