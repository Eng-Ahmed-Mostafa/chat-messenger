<?php

namespace App\Interface\Group;

interface GroupInterFace
{
    public function getGroupById(int $groupId);
    public function groupTyping(int $groupId): void;
    public function groupStoppedTyping(int $groupId): void;
    public function createGroup(string $groupName);
    public function addUsersToGroup(int $groupId, array $userIds);
}
