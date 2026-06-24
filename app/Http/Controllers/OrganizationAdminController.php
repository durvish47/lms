<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreOrganizationAdminRequest;

class OrganizationAdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $admins = User::role('admin')
            ->when(
                !$user->isSuperAdmin(),
                fn ($q) => $q->where(
                    'organization_id',
                    $user->organization_id
                )
            )
            ->get();

        return view('organization-admins.index', compact('admins'));
    }

    public function create()
    {
        $organizations = Organization::all();

        return view(
            'organization-admins.create',
            compact('organizations')
        );
    }

    public function store(StoreOrganizationAdminRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'organization_id' => $request->organization_id,
            'user_type' => 'organization',
        ]);

        $user->assignRole('admin');

        return redirect()
            ->route('organization-admins.index');
    }
}