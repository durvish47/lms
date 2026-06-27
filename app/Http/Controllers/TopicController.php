<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Organization;
use App\Http\Requests\StoreTopicRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'published' => ['nullable', Rule::in(['published', 'draft'])],
            'self_enrollment' => ['nullable', Rule::in(['enabled', 'disabled'])],
        ]);

        $organizationId = $user->isSuperAdmin()
            ? ($validated['organization_id'] ?? null)
            : $user->organization_id;

        if ($user->isSuperAdmin() && $organizationId) {
            abort_unless(Organization::whereKey($organizationId)->exists(), 403);
        }

        $search = trim((string) $request->query('search', ''));

        $topics = Topic::query()
            ->when(
                $user->isSuperAdmin() && $organizationId,
                fn ($query) => $query->where('organization_id', $organizationId)
            )
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['published'] ?? null),
                fn ($query) => $query->where('is_published', $validated['published'] === 'published')
            )
            ->when(
                ! empty($validated['self_enrollment'] ?? null),
                fn ($query) => $query->where('allow_self_enrollment', $validated['self_enrollment'] === 'enabled')
            )
        ->latest()
        ->paginate(15)
        ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view('topics.index', compact('topics', 'organizations'));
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
