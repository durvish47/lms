<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Skill;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $search = trim((string) $request->query('search', ''));
        $organizationId = $user->isSuperAdmin()
            ? ($validated['organization_id'] ?? null)
            : $user->organization_id;

        if ($user->isSuperAdmin() && $organizationId) {
            abort_unless(Organization::whereKey($organizationId)->exists(), 403);
        }

        $skills = Skill::query()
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
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['status'] ?? null),
                fn ($query) => $query->where('is_active', $validated['status'] === 'active')
            )->latest()
        ->paginate(15)
        ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view(
            'skills.index',
            compact('skills', 'organizations')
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
