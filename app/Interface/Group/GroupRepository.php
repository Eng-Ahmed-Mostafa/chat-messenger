<?php

namespace App\Interface\Group;

use App\Events\GroupTyping;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;

class GroupRepository implements GroupInterFace
{
    public function getGroupById(int $groupId)
    {
        return Group::findOrFail($groupId);
    }

    public function groupTyping(int $groupId): void{
        broadcast(new GroupTyping($groupId, Auth::user()->name, Auth::id()))->toOthers();
    }

    public function createGroup(string $groupName)
    {
        return Group::create(['name' => $groupName]);
    }

    public function addUsersToGroup(int $groupId, array $userIds)
    {
        $group = $this->getGroupById($groupId);
        $group->users()->attach($userIds);
    }
}
