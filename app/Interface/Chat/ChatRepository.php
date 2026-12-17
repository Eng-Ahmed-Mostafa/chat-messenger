<?php

namespace App\Interface\Chat;

use App\Events\UserTyping;
use App\Support\Realtime;
use App\Support\Typing;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatRepository implements ChatInterFace
{
    public function userTyping(int $senderId, int $receiverId)
    {
        Typing::mark(Typing::directKey($senderId, $receiverId), $senderId, Auth::user()->name);

        Realtime::broadcast(new UserTyping($senderId, $receiverId));
    }

    public function userStoppedTyping(int $senderId, int $receiverId)
    {
        Typing::forget(Typing::directKey($senderId, $receiverId), $senderId);

        Realtime::broadcast(new UserTyping($senderId, $receiverId));
    }

    public function setOnline()
    {
        Cache::put('user-is-online-' . Auth::id(), true, now()->addMinutes(5));

    }

    public function setOffline()
    {
        Cache::forget('user-is-online-' . Auth::id());
    }
}
