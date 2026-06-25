<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $skills = Skill::when(
            !$user->isSuperAdmin(),
            fn ($q) => $q->where(
                'organization_id',
                $user->organization_id
            )
        )->latest()
        ->paginate(12)
        ->withQueryString();

        return view(
            'skills.index',
            compact('skills')
        );
    }

    public function create(): View
    {
        return view('skills.create');
    }

    public function store(StoreSkillRequest $request): RedirectResponse
    {
        $user = auth()->user();

        Skill::create([
            'organization_id' => $user->isSuperAdmin()
                ? null
                : $user->organization_id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()
            ->route('skills.index');
    }

    public function edit(Skill $skill): View|RedirectResponse
    {
        if (!$this->canManageSkill($skill)) {
            return redirect()
                ->route('skills.index')
                ->with('error', 'You are not allowed to edit this skill.');
        }

        return view(
            'skills.edit',
            compact('skill')
        );
    }

    public function update(StoreSkillRequest $request, Skill $skill): RedirectResponse
    {
        if (!$this->canManageSkill($skill)) {
            return redirect()
                ->route('skills.index')
                ->with('error', 'You are not allowed to update this skill.');
        }

        $skill->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        if (!$this->canManageSkill($skill)) {
            return redirect()
                ->route('skills.index')
                ->with('error', 'You are not allowed to delete this skill.');
        }

        if ($skill->questions()->exists()) {
            return redirect()
                ->route('skills.index')
                ->with('error', 'This skill cannot be deleted because it is linked to one or more questions.');
        }

        $skill->delete();

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill deleted successfully.');
    }

    private function canManageSkill(Skill $skill): bool
    {
        $user = auth()->user();

        return $user->isSuperAdmin()
            || $skill->organization_id === $user->organization_id;
    }
}
