<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Chapter;
use App\Http\Requests\StoreChapterRequest;

class ChapterController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $chapters = Chapter::with('topic')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->whereHas(
                    'topic',
                    fn ($topicQuery) => $topicQuery->where(
                        'organization_id',
                        $user->organization_id
                    )
                )
            )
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
        $user = auth()->user();
        $topic = Topic::findOrFail($request->topic_id);

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === $user->organization_id,
            403
        );

        Chapter::create([
            'topic_id' => $topic->id,
            'title' => $request->title,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 1,
            'is_published' => false,
        ]);

        return redirect()->route('chapters.index');
    }
}
