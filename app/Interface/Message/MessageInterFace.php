<?php

namespace App\Interface\Message;

use App\Models\GroupMessage;
use App\Models\Message;

interface MessageInterFace
{
    public function getMessages(int $receiverId, int $limit = 50);
    public function countMessages(int $receiverId): int;
    public function createMessage(int $receiverId, string $message);
    public function sentMessage(Message $message);

    // Group message methods
    public function getGroupMessages(int $groupId, int $limit = 50);
    public function countGroupMessages(int $groupId): int;
    public function createGroupMessage(int $groupId, string $message);
    public function sentGroupMessage(GroupMessage $message);
}
