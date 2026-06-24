<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;

class GroupController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $groups = Group::with([
            'organization',
            'trainers',
            'learners'
        ])
        ->when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )
        ->latest()
        ->get();

        return view(
            'groups.index',
            compact('groups')
        );
    }

    public function create()
    {
        $user = auth()->user();

        $trainers = User::role('trainer')
            ->where(
                'organization_id',
                $user->organization_id
            )
            ->get();

        $learners = User::role('learner')
            ->where(
                'organization_id',
                $user->organization_id
            )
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
        $group = Group::create([

            'organization_id' =>
                auth()->user()->organization_id,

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
        $group->load([
            'organization',
            'trainers',
            'learners'
        ]);

        return view(
            'groups.show',
            compact('group')
        );
    }

    public function edit(Group $group)
    {
        $user = auth()->user();

        $trainers = User::role('trainer')
            ->where(
                'organization_id',
                $user->organization_id
            )
            ->get();

        $learners = User::role('learner')
            ->where(
                'organization_id',
                $user->organization_id
            )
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
        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with(
                'success',
                'Group deleted successfully.'
            );
    }
}