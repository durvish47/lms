<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreLearnerRequest;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LearnerController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'user_type' => ['nullable', Rule::in(['independent', 'organization'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $organizationId = $user->isSuperAdmin()
            ? ($validated['organization_id'] ?? null)
            : $user->organization_id;

        if ($user->isSuperAdmin() && $organizationId) {
            abort_unless(
                Organization::whereKey($organizationId)->exists(),
                403
            );
        }

        $search = trim((string) $request->query('search', ''));

        $learners = User::role('learner')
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
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['user_type'] ?? null),
                fn ($query) => $query->where('user_type', $validated['user_type'])
            )
            ->when(
                ! empty($validated['status'] ?? null),
                fn ($query) => $query->where('is_active', $validated['status'] === 'active')
            )
            ->with('organization')
            ->paginate(15)
            ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view(
            'learners.index',
            compact('learners', 'organizations')
        );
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

        return view('learners.create', compact('organizations'));
    }

    public function store(StoreLearnerRequest $request): RedirectResponse
    {
        $user = auth()->user();

        $learner = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $user->isSuperAdmin()
                ? ($request->organization_id ?: null)
                : $user->organization_id,
            'user_type' => $request->organization_id
                ? 'organization'
                : 'independent',
            'is_active' => true,
        ]);

        $learner->assignRole('learner');

        return redirect()
            ->route('learners.index')
            ->with('success', 'Learner created successfully.');
    }

    public function show(User $learner): View
    {
        $this->authorizeLearner($learner);

        $learner->load('organization', 'enrollments.topic');

        return view('learners.show', compact('learner'));
    }

    public function edit(User $learner): View
    {
        $this->authorizeLearner($learner);

        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where('id', $user->organization_id)->get();

        return view(
            'learners.edit',
            compact('learner', 'organizations')
        );
    }

    public function update(Request $request, User $learner): RedirectResponse
    {
        $this->authorizeLearner($learner);

        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($learner),
            ],
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'password' => ['nullable', 'min:8'],
        ]);

        $organizationId = $learner->organization_id;

        if ($user->isSuperAdmin()) {
            $organizationId = $validated['organization_id'] ?: null;
        }

        $learner->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_id' => $organizationId,
            'user_type' => $organizationId ? 'organization' : 'independent',
        ]);

        if (!empty($validated['password'])) {
            $learner->password = Hash::make($validated['password']);
        }

        $learner->save();

        return redirect()
            ->route('learners.show', $learner)
            ->with('success', 'Learner updated successfully.');
    }

    public function toggleStatus(User $learner): RedirectResponse
    {
        $this->authorizeLearner($learner);

        $learner->update([
            'is_active' => !$learner->is_active,
        ]);

        return back()->with(
            'success',
            $learner->is_active ? 'Learner reactivated successfully.' : 'Learner deactivated successfully.'
        );
    }

    private function authorizeLearner(User $learner): void
    {
        $user = auth()->user();

        abort_unless(
            $learner->hasRole('learner')
                && !$learner->hasAnyRole(['superadmin', 'admin', 'trainer'])
                && (
                    $user->isSuperAdmin()
                    || $learner->organization_id === $user->organization_id
                ),
            404
        );
    }
}
