<?php

namespace App\Support;

use App\Models\GroupMessage;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Conversations
{
    public static function people()
    {
        return User::where('id', '!=', Auth::id())->orderBy('name')->get();
    }

    public static function groups()
    {
        return Auth::user()->groups()->orderBy('name')->get();
    }

    public static function directPreview(int $otherId): ?Message
    {
        return Message::where(function ($q) use ($otherId) {
            $q->where('sender_id', Auth::id())->where('receiver_id', $otherId);
        })->orWhere(function ($q) use ($otherId) {
            $q->where('sender_id', $otherId)->where('receiver_id', Auth::id());
        })->latest('id')->first();
    }

    public static function groupPreview(int $groupId): ?GroupMessage
    {
        return GroupMessage::where('group_id', $groupId)->latest('id')->first();
    }

    public static function activeUserId(): ?int
    {
        $id = request()->route('receiverId');
        return $id ? (int) $id : null;
    }

    public static function activeGroupId(): ?int
    {
        $id = request()->route('groupId');
        return $id ? (int) $id : null;
    }
}
