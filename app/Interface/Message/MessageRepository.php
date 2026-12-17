<?php

namespace App\Interface\Message;

use App\Events\GroupMessageSent;
use App\Events\SentMessage;
use App\Models\GroupMessage;
use App\Models\Message;
use App\Support\Realtime;
use Illuminate\Support\Facades\Auth;

class MessageRepository implements MessageInterFace
{
    public function getMessages(int $receiverId, int $limit = 50)
    {
        return $this->conversation($receiverId)
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }

    public function countMessages(int $receiverId): int
    {
        return $this->conversation($receiverId)->count();
    }

    public function createMessage(int $receiverId, string $message)
    {
        return Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiverId,
            'message' => $message,
        ]);
    }

    public function sentMessage(Message $message)
    {
        Realtime::broadcast(new SentMessage($message));
    }

    // Group message methods
    public function getGroupMessages(int $groupId, int $limit = 50)
    {
        return GroupMessage::where('group_id', $groupId)
            ->with('sender')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }

    public function countGroupMessages(int $groupId): int
    {
        return GroupMessage::where('group_id', $groupId)->count();
    }

    public function createGroupMessage(int $groupId, string $message)
    {
        return GroupMessage::create([
            'group_id' => $groupId,
            'sender_id' => Auth::id(),
            'message' => $message,
        ]);
    }

    public function sentGroupMessage(GroupMessage $message)
    {
        Realtime::broadcast(new GroupMessageSent($message));
    }

    /**
     * Messages between the signed-in user and one other user, either direction.
     */
    private function conversation(int $receiverId)
    {
        $userId = Auth::id();

        return Message::where(function ($query) use ($receiverId, $userId) {
            $query->where('receiver_id', $userId)->where('sender_id', $receiverId);
        })->orWhere(function ($query) use ($receiverId, $userId) {
            $query->where('receiver_id', $receiverId)->where('sender_id', $userId);
        });
    }
}
