<?php

namespace App\Http\Controllers;

use App\Services\ActivityFeedService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request, ActivityFeedService $feedService): View
    {
        $user = auth()->user();

        abort_unless($user->isSuperAdmin() || $user->isAdmin(), 403);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'activity_types' => ['nullable', 'array'],
            'activity_types.*' => ['string', Rule::in([
                'organization',
                'admin',
                'trainer',
                'learner',
                'topic',
                'chapter',
                'module',
                'quiz',
                'assignment',
                'enrollment',
                'quiz_attempt',
                'assignment_submission',
                'assignment_review',
            ])],
            'author_ids' => ['nullable', 'array'],
            'author_ids.*' => ['integer'],
            'organization_ids' => ['nullable', 'array'],
            'organization_ids.*' => ['integer'],
            'days' => ['nullable', 'array'],
            'days.*' => ['string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        if (! $user->isSuperAdmin()) {
            unset($validated['organization_ids']);
        }

        $activities = $feedService->records($user, $validated, 500);
        $options = $feedService->options($user);
        $authors = $options['authors'];
        $organizations = $options['organizations'];
        $activityTypes = $options['activityTypes'];
        $days = $options['days'];

        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 20;
        $paginatedActivities = new LengthAwarePaginator(
            $activities->forPage($page, $perPage)->values(),
            $activities->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $summary = [
            'total' => $activities->count(),
            'today' => $activities->filter(fn ($activity) => $activity['occurred_at']->isToday())->count(),
            'authors' => $activities->pluck('author_id')->filter()->unique()->count(),
            'organizations' => $activities->pluck('organization_id')->filter()->unique()->count(),
        ];

        return view('activities.index', compact(
            'paginatedActivities',
            'authors',
            'organizations',
            'activityTypes',
            'days',
            'summary'
        ));
    }
}
