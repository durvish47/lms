<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Group;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_ids' => ['nullable', 'array'],
            'organization_ids.*' => ['integer'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'trainer_ids' => ['nullable', 'array'],
            'trainer_ids.*' => ['integer'],
        ]);

        $search = trim((string) $request->query('search', ''));
        $organizationIds = collect($validated['organization_ids'] ?? [])
            ->filter()
            ->map(fn ($organizationId) => (int) $organizationId)
            ->unique()
            ->values();
        $trainerIds = collect($validated['trainer_ids'] ?? [])
            ->filter()
            ->map(fn ($trainerId) => (int) $trainerId)
            ->unique()
            ->values();

        $groups = Group::with([
            'organization',
            'trainers',
            'learners'
        ])
        ->when($user->isSuperAdmin() && $organizationIds->isNotEmpty(), fn ($query) => $query->whereIn('organization_id', $organizationIds))
        ->when(
            ! $user->isSuperAdmin(),
            fn ($query) => $query->where(
                'organization_id',
                $user->organization_id
            )
        )
        ->when(
            $user->isTrainer(),
            fn ($query) => $query->whereHas('trainers', fn ($trainerQuery) => $trainerQuery->whereKey($user->id))
        )
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($nested) use ($search) {
                $nested->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        })
        ->when(
            ! empty($validated['status'] ?? null),
            fn ($query) => $query->where('status', $validated['status'])
        )
        ->when(
            $trainerIds->isNotEmpty(),
            fn ($query) => $query->whereHas('trainers', fn ($trainerQuery) => $trainerQuery->whereIn('users.id', $trainerIds))
        )
        ->latest()
        ->paginate(15)
        ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        $trainers = User::role('trainer')
            ->when(
                $user->isSuperAdmin() && $organizationIds->isNotEmpty(),
                fn ($query) => $query->whereIn('organization_id', $organizationIds)
            )
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->orderBy('name')
            ->get();

        return view(
            'groups.index',
            compact('groups', 'organizations', 'trainers')
        );
    }

    public function create()
    {
        $user = auth()->user();

        $trainers = User::role('trainer')
            ->with('organization:id,name')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->orderBy('name')
            ->get();

        $learners = User::role('learner')
            ->with('organization:id,name')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->orderBy('name')
            ->get();

        return view(
            'groups.create',
            compact(
                'trainers',
                'learners'
            )
        );
    }

    public function store()
    {
        $user = auth()->user();
        $trainerIds = (array) request('trainers', []);
        $learnerIds = (array) request('learners', []);

        $trainers = User::role('trainer')
            ->whereIn('id', $trainerIds)
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        $learners = User::role('learner')
            ->whereIn('id', $learnerIds)
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        abort_unless(
            $trainers->count() === count($trainerIds)
                && $learners->count() === count($learnerIds),
            403
        );

        $organizationId = $user->isSuperAdmin()
            ? $this->resolveOrganizationId(
                $trainers,
                $learners
            )
            : $user->organization_id;

        abort_unless(
            $organizationId !== null,
            403
        );

        $group = Group::create([

            'organization_id' =>
                $organizationId,

            'name' =>
                request('name'),

            'description' =>
                request('description'),

            'status' =>
                'active',

            'created_by' =>
                auth()->id(),
        ]);

        $group->trainers()
            ->sync(
                request('trainers', [])
            );

        $group->learners()
            ->sync(
                request('learners', [])
            );

        return redirect()
            ->route('groups.index')
            ->with(
                'success',
                'Group created successfully.'
            );
    }

    public function show(Group $group)
    {
        $this->authorizeGroupView($group);

        $group->load([
            'organization',
            'trainers',
            'learners'
        ]);

        $assignments = Assignment::query()
            ->select('id', 'topic_id', 'created_by', 'title', 'due_date', 'status', 'max_marks')
            ->with([
                'topic:id,title',
                'creator:id,name',
            ])
            ->withCount('submissions')
            ->whereHas('groups', fn ($query) => $query->whereKey($group->id))
            ->latest()
            ->get();

        return view(
            'groups.show',
            compact('group', 'assignments')
        );
    }

    public function edit(Group $group)
    {
        $user = auth()->user();

        $this->authorizeGroupManage($group);

        $trainers = User::role('trainer')
            ->with('organization:id,name')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->orderBy('name')
            ->get();

        $learners = User::role('learner')
            ->with('organization:id,name')
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->orderBy('name')
            ->get();

        return view(
            'groups.edit',
            compact(
                'group',
                'trainers',
                'learners'
            )
        );
    }

    public function update(Group $group)
    {
        $this->authorizeGroupManage($group);

        $user = auth()->user();
        $trainerIds = (array) request('trainers', []);
        $learnerIds = (array) request('learners', []);

        $trainers = User::role('trainer')
            ->whereIn('id', $trainerIds)
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        $learners = User::role('learner')
            ->whereIn('id', $learnerIds)
            ->when(
                !$user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        abort_unless(
            $trainers->count() === count($trainerIds)
                && $learners->count() === count($learnerIds),
            403
        );

        if ($user->isSuperAdmin()) {
            $organizationId = $this->resolveOrganizationId(
                $trainers,
                $learners
            );

            abort_unless(
                $organizationId === $group->organization_id,
                403
            );
        }

        $group->update([

            'name' =>
                request('name'),

            'description' =>
                request('description'),

            'status' =>
                request('status'),
        ]);

        $group->trainers()
            ->sync(
                request('trainers', [])
            );

        $group->learners()
            ->sync(
                request('learners', [])
            );

        return redirect()
            ->route(
                'groups.show',
                $group
            )
            ->with(
                'success',
                'Group updated successfully.'
            );
    }

    public function destroy(Group $group)
    {
        $this->authorizeGroupManage($group);

        if (
            $group->trainers()->exists()
            || $group->learners()->exists()
        ) {
            return redirect()
                ->route('groups.show', $group)
                ->with(
                    'error',
                    'Groups with trainers or learners cannot be deleted. Remove memberships first.'
                );
        }

        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with(
                'success',
                'Group deleted successfully.'
            );
    }

    private function authorizeGroupView(Group $group): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || ($user->isAdmin() && $group->organization_id === $user->organization_id)
                || ($user->isTrainer() && $group->trainers()->whereKey($user->id)->exists()),
            403
        );
    }

    private function authorizeGroupManage(Group $group): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isSuperAdmin()
                || ($user->isAdmin() && $group->organization_id === $user->organization_id),
            403
        );
    }

    private function resolveOrganizationId($trainers, $learners): ?int
    {
        $organizationIds = $trainers
            ->pluck('organization_id')
            ->merge($learners->pluck('organization_id'))
            ->filter()
            ->unique()
            ->values();

        return $organizationIds->count() === 1
            ? $organizationIds->first()
            : null;
    }
}
