<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrganizationApprovalController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $pendingOrganizations = Organization::query()
            ->where('status', 'pending')
            ->latest('updated_at')
            ->paginate(12);

        $activeCount = Organization::where('status', 'active')->count();
        $inactiveCount = Organization::where('status', 'inactive')->count();

        return view(
            'organization-approvals.index',
            compact('pendingOrganizations', 'activeCount', 'inactiveCount')
        );
    }

    public function approve(Organization $organization): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $organization->update([
            'status' => 'active',
        ]);

        return back()->with('success', 'Organization approved successfully.');
    }

    public function reject(Organization $organization): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $organization->update([
            'status' => 'inactive',
        ]);

        return back()->with('success', 'Organization rejected successfully.');
    }
}
