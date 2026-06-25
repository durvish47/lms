<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Organization;
use App\Http\Requests\StoreTopicRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(): View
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
        ->paginate(12)
        ->withQueryString();

        return view('topics.index', compact('topics'));
    }

    public function create(): View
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

    public function store(StoreTopicRequest $request): RedirectResponse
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

        return redirect()
            ->route('topics.index')
            ->with('success', 'Topic created successfully.');
    }

    public function show(Topic $topic): View
    {
        $this->authorizeTopic($topic);

        $topic->load('organization', 'creator', 'chapters', 'quizzes');

        return view('topics.show', compact('topic'));
    }

    public function edit(Topic $topic): View
    {
        $this->authorizeTopic($topic);

        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where('id', $user->organization_id)->get();

        return view('topics.edit', compact('topic', 'organizations'));
    }

    public function update(StoreTopicRequest $request, Topic $topic): RedirectResponse
    {
        $this->authorizeTopic($topic);

        $user = auth()->user();
        $organizationId = $topic->organization_id;

        if ($user->isSuperAdmin()) {
            $organizationId = $request->organization_id ?: null;
        }

        $topic->update([
            'title' => $request->title,
            'description' => $request->description,
            'organization_id' => $organizationId,
            'allow_self_enrollment' => $request->boolean('allow_self_enrollment'),
        ]);

        return redirect()
            ->route('topics.show', $topic)
            ->with('success', 'Topic updated successfully.');
    }

    public function togglePublish(Topic $topic): RedirectResponse
    {
        $this->authorizeTopic($topic);

        $topic->update([
            'is_published' => !$topic->is_published,
        ]);

        return back()->with(
            'success',
            $topic->is_published ? 'Topic published successfully.' : 'Topic unpublished successfully.'
        );
    }

    private function authorizeTopic(Topic $topic): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || $topic->organization_id === $user->organization_id,
            403
        );
    }
}
