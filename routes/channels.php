<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{senderId}.{receiverId}', function ($user, $senderId, $receiverId) {
    return (int) $user->id === (int) $receiverId || (int) $user->id === (int) $senderId;
});

Broadcast::channel('typing.{typerId}.{receiverId}', function ($user, $typerId, $receiverId) {
    return (int) $user->id === (int) $receiverId || (int) $user->id === (int) $typerId;
});

Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('group.{groupId}', function ($user, $groupId) {
    return $user->groups()->where('groups.id', $groupId)->exists();
});

Broadcast::channel('group.typing.{groupId}', function ($user, $groupId) {
    return $user->groups()->where('groups.id', $groupId)->exists();
});


