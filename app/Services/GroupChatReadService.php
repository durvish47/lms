<?php

namespace App\Services;

use App\Models\Group;
use App\Models\GroupChatRead;
use App\Models\GroupMessage;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class GroupChatReadService
{
    public function markRead(User $user, Group $group): void
    {
        GroupChatRead::updateOrCreate(
            [
                'group_id' => $group->id,
                'user_id' => $user->id,
            ],
            [
                'last_read_at' => now(),
            ]
        );
    }

    public function hasUnreadMessages(User $user): bool
    {
        $groupIds = $this->accessibleGroups($user)->pluck('id');

        if ($groupIds->isEmpty()) {
            return false;
        }

        $latestMessages = GroupMessage::query()
            ->selectRaw('group_id, max(created_at) as latest_message_at')
            ->whereIn('group_id', $groupIds)
            ->groupBy('group_id')
            ->pluck('latest_message_at', 'group_id');

        if ($latestMessages->isEmpty()) {
            return false;
        }

        $reads = GroupChatRead::query()
            ->where('user_id', $user->id)
            ->whereIn('group_id', $groupIds)
            ->pluck('last_read_at', 'group_id');

        foreach ($latestMessages as $groupId => $latestAt) {
            $lastReadAt = $reads->get($groupId);

            if (! $lastReadAt) {
                return true;
            }

            if (Carbon::parse($latestAt)->greaterThan(Carbon::parse($lastReadAt))) {
                return true;
            }
        }

        return false;
    }

    public function accessibleGroups(User $user): Collection
    {
        $query = Group::query();

        if ($user->isSuperAdmin()) {
            return $query->pluck('id');
        }

        if ($user->isAdmin()) {
            $query->where('organization_id', $user->organization_id);
        } elseif ($user->isTrainer()) {
            $query->whereHas('trainers', fn ($trainerQuery) => $trainerQuery->whereKey($user->id));
        } elseif ($user->isLearner()) {
            $query->whereHas('learners', fn ($learnerQuery) => $learnerQuery->whereKey($user->id));
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query->pluck('id');
    }
}
