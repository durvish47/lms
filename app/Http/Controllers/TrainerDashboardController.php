<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use App\Models\Topic;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class TrainerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        abort_unless(
            $user->isTrainer() || $user->isAdmin() || $user->isSuperAdmin(),
            403
        );

        $trainerId = auth()->id();
        $organizationId = $user->organization_id;
        $groupIds = collect();

        if ($user->isTrainer()) {
            $trainerGroups = $user->trainerGroups()->get();
            $groupIds = $trainerGroups->pluck('id');
            $groups = $trainerGroups->count();

            $learners = User::role('learner')
                ->whereHas(
                    'learnerGroups',
                    fn ($query) => $query->whereIn(
                        'groups.id',
                        $groupIds
                    )
                )
                ->count();

            $attemptsQuery = QuizAttempt::query()
                ->select('id', 'quiz_id', 'user_id', 'score_percentage', 'is_passed', 'created_at')
                ->with([
                    'quiz:id,title',
                    'user:id,name',
                ])->whereHas(
                'user',
                fn ($query) => $query
                    ->role('learner')
                    ->whereHas(
                        'learnerGroups',
                        fn ($groupQuery) => $groupQuery->whereIn(
                            'groups.id',
                            $groupIds
                        )
                    )
            );

            $topics = Topic::where(
                'organization_id',
                $organizationId
            )
            ->where(
                'created_by',
                $trainerId
            )->count();

            $questions = Question::where(
                'organization_id',
                $organizationId
            )
            ->where(
                'created_by',
                $trainerId
            )->count();

            $quizzes = Quiz::where(
                'organization_id',
                $organizationId
            )
            ->where(
                'created_by',
                $trainerId
            )->count();
        } else {
            $groups = Group::where(
                'organization_id',
                $organizationId
            )->count();

            $learners = User::role('learner')
                ->where(
                    'organization_id',
                    $organizationId
                )
                ->count();

            $attemptsQuery = QuizAttempt::query()
                ->select('id', 'quiz_id', 'user_id', 'score_percentage', 'is_passed', 'created_at')
                ->with([
                    'quiz:id,title',
                    'user:id,name',
                ])->whereHas(
                'user',
                fn ($query) => $query
                    ->role('learner')
                    ->where(
                        'organization_id',
                        $organizationId
                    )
            );

            $topics = Topic::where(
                'organization_id',
                $organizationId
            )->count();

            $questions = Question::where(
                'organization_id',
                $organizationId
            )->count();

            $quizzes = Quiz::where(
                'organization_id',
                $organizationId
            )->count();
        }

        $attemptStatsQuery = QuizAttempt::query()
            ->whereHas(
                'user',
                fn ($query) => $query
                    ->role('learner')
                    ->when(
                        $user->isTrainer(),
                        fn ($trainerQuery) => $trainerQuery->whereHas(
                            'learnerGroups',
                            fn ($groupQuery) => $groupQuery->whereIn('groups.id', $groupIds)
                        ),
                        fn ($organizationQuery) => $organizationQuery->where(
                            'organization_id',
                            $organizationId
                        )
                    )
            );

        $attemptStats = $attemptStatsQuery
            ->selectRaw('count(*) as attempts, coalesce(avg(score_percentage), 0) as average_score')
            ->first();

        $attempts = (int) ($attemptStats->attempts ?? 0);
        $averageScore = round((float) ($attemptStats->average_score ?? 0), 2);

        $recentAttempts =
            (clone $attemptsQuery)
            ->latest('id')
            ->take(10)
            ->get();

        return view(
            'dashboards.trainer',
            compact(
                'topics',
                'questions',
                'quizzes',
                'learners',
                'groups',
                'attempts',
                'averageScore',
                'recentAttempts'
            )
        );
    }
}
