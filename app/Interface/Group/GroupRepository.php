<?php

namespace App\Interface\Group;

use App\Events\ConversationListChanged;
use App\Events\GroupTyping;
use App\Models\Group;
use App\Support\Realtime;
use App\Support\Typing;
use Illuminate\Support\Facades\Auth;

class GroupRepository implements GroupInterFace
{
    public function getGroupById(int $groupId)
    {
        return Group::findOrFail($groupId);
    }

    public function groupTyping(int $groupId): void
    {
        Typing::mark(Typing::groupKey($groupId), Auth::id(), Auth::user()->name);

        Realtime::broadcast(new GroupTyping($groupId, Auth::user()->name, Auth::id()));
    }

    public function groupStoppedTyping(int $groupId): void
    {
        Typing::forget(Typing::groupKey($groupId), Auth::id());

        Realtime::broadcast(new GroupTyping($groupId, Auth::user()->name, Auth::id()));
    }

    public function createGroup(string $groupName)
    {
        return Group::create(['name' => $groupName]);
    }

    public function addUsersToGroup(int $groupId, array $userIds)
    {
        $group = $this->getGroupById($groupId);
        $group->users()->attach($userIds);

        // Tell everyone in the group that their sidebar changed, so the group
        // appears for the people just added without a reload.
        foreach ($userIds as $userId) {
            Realtime::broadcast(new ConversationListChanged((int) $userId));
        }
    }
}
