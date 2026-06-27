<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreOrganizationAdminRequest;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationAdminController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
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

        $admins = User::role('admin')
            ->when($user->isSuperAdmin() && $organizationId, fn ($query) => $query->where('organization_id', $organizationId))
            ->when(! $user->isSuperAdmin(), fn ($query) => $query->where('organization_id', $user->organization_id))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                ! empty($validated['status'] ?? null),
                fn ($query) => $query->where('is_active', $validated['status'] === 'active')
            )
            ->when(
                !$user->isSuperAdmin(),
                fn ($q) => $q->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->with('organization')
            ->paginate(15)
            ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view('organization-admins.index', compact('admins', 'organizations'));
    }

    public function create(): View
    {
        $organizations = Organization::all();

        return view(
            'organization-admins.create',
            compact('organizations')
        );
    }

    public function store(StoreOrganizationAdminRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $request->organization_id,
            'user_type' => 'organization',
            'is_active' => true,
        ]);

        $user->assignRole('admin');

        return redirect()
            ->route('organization-admins.index')
            ->with('success', 'Organization admin created successfully.');
    }

    public function show(User $admin): View
    {
        $this->authorizeAdmin($admin);

        return view(
            'organization-admins.show',
            compact('admin')
        );
    }

    public function edit(User $admin): View
    {
        $this->authorizeAdmin($admin);

        $organizations = Organization::all();

        return view(
            'organization-admins.edit',
            compact('admin', 'organizations')
        );
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        $this->authorizeAdmin($admin);

        $validated = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($admin),
            ],
            'organization_id' => ['required', 'exists:organizations,id'],
            'password' => ['nullable', 'min:8'],
        ]);

        $admin->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_id' => $validated['organization_id'],
            'user_type' => 'organization',
        ]);

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()
            ->route('organization-admins.show', $admin)
            ->with('success', 'Organization admin updated successfully.');
    }

    public function toggleStatus(User $admin): RedirectResponse
    {
        $this->authorizeAdmin($admin);

        abort_if($admin->is(auth()->user()), 403);

        $admin->update([
            'is_active' => !$admin->is_active,
        ]);

        return back()->with(
            'success',
            $admin->is_active ? 'Admin reactivated successfully.' : 'Admin deactivated successfully.'
        );
    }

    private function authorizeAdmin(User $admin): void
    {
        abort_unless(
            $admin->hasRole('admin')
                && !$admin->hasAnyRole(['superadmin', 'trainer', 'learner']),
            404
        );
    }
}
