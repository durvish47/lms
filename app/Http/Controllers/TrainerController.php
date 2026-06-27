<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreTrainerRequest;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainerController extends Controller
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

        $trainers = User::role('trainer')
            ->when(
                $user->isSuperAdmin() && $organizationId,
                fn ($query) => $query->where('organization_id', $organizationId)
            )
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'organization_id',
                    $user->organization_id
                )
            )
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
            ->with('organization')
            ->paginate(15)
            ->withQueryString();

        $organizations = $user->isSuperAdmin()
            ? Organization::orderBy('name')->get()
            : collect();

        return view('trainers.index', compact('trainers', 'organizations'));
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

        return view('trainers.create', compact('organizations'));
    }

    public function store(StoreTrainerRequest $request): RedirectResponse
    {
        $user = auth()->user();

        $trainer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $user->isSuperAdmin()
                ? $request->organization_id
                : $user->organization_id,
            'user_type' => 'organization',
            'is_active' => true,
        ]);

        $trainer->assignRole('trainer');

        return redirect()
            ->route('trainers.index')
            ->with('success', 'Trainer created successfully.');
    }

    public function show(User $trainer): View
    {
        $this->authorizeTrainer($trainer);

        return view('trainers.show', compact('trainer'));
    }

    public function edit(User $trainer): View
    {
        $this->authorizeTrainer($trainer);

        $user = auth()->user();

        $organizations = $user->isSuperAdmin()
            ? Organization::all()
            : Organization::where('id', $user->organization_id)->get();

        return view(
            'trainers.edit',
            compact('trainer', 'organizations')
        );
    }

    public function update(Request $request, User $trainer): RedirectResponse
    {
        $this->authorizeTrainer($trainer);

        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($trainer),
            ],
            'organization_id' => ['required', 'exists:organizations,id'],
            'password' => ['nullable', 'min:8'],
        ]);

        $organizationId = $user->isSuperAdmin()
            ? (int) $validated['organization_id']
            : $user->organization_id;

        abort_unless(
            $user->isSuperAdmin()
                || $organizationId === $trainer->organization_id,
            403
        );

        $trainer->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'organization_id' => $organizationId,
            'user_type' => 'organization',
        ]);

        if (!empty($validated['password'])) {
            $trainer->password = Hash::make($validated['password']);
        }

        $trainer->save();

        return redirect()
            ->route('trainers.show', $trainer)
            ->with('success', 'Trainer updated successfully.');
    }

    public function toggleStatus(User $trainer): RedirectResponse
    {
        $this->authorizeTrainer($trainer);

        $trainer->update([
            'is_active' => !$trainer->is_active,
        ]);

        return back()->with(
            'success',
            $trainer->is_active ? 'Trainer reactivated successfully.' : 'Trainer deactivated successfully.'
        );
    }

    private function authorizeTrainer(User $trainer): void
    {
        $user = auth()->user();

        abort_unless(
            $trainer->hasRole('trainer')
                && !$trainer->hasAnyRole(['superadmin', 'admin', 'learner'])
                && (
                    $user->isSuperAdmin()
                    || $trainer->organization_id === $user->organization_id
                ),
            404
        );
    }
}
