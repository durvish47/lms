<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Http\Requests\StoreSkillRequest;

class SkillController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $skills = Skill::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )->latest()->get();

        return view(
            'skills.index',
            compact('skills')
        );
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(StoreSkillRequest $request)
    {
        $user = auth()->user();

        Skill::create([
            'organization_id' => $user->isSuperAdmin()
                ? ($request->organization_id ?? null)
                : $user->organization_id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()
            ->route('skills.index');
    }
}
