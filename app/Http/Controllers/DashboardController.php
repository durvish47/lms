<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Services\ActivityFeedService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        abort_unless($user->isSuperAdmin() || $user->isAdmin(), 403);

        $feedService = app(ActivityFeedService::class);
        $recentActivities = $feedService->records($user, [], 5);
        $pendingApprovalsCount = $user->isSuperAdmin()
            ? Organization::where('status', 'pending')->count()
            : 0;

        return view('dashboard', compact('recentActivities', 'pendingApprovalsCount'));
    }
}
