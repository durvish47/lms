<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Organization;
use App\Http\Requests\StoreTopicRequest;

class TopicController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $topics = Topic::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )
        ->latest()
        ->get();

        return view('topics.index', compact('topics'));
    }

    public function create()
    {
        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where(
                'id',
                $user->organization_id
            )->get();

        return view(
            'topics.create',
            compact('organizations')
        );
    }

    public function store(StoreTopicRequest $request)
    {
        $user = auth()->user();

        Topic::create([
            'title' => $request->title,
            'description' => $request->description,
            'organization_id' => $user->isSuperAdmin()
                ? ($request->organization_id ?: null)
                : $user->organization_id,
            'created_by' => auth()->id(),
            'is_published' => false,
            'allow_self_enrollment'
            => $request->boolean(
                'allow_self_enrollment'
            ),
        ]);

        return redirect()->route('topics.index');
    }
}
