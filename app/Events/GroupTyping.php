<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GroupTyping implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $groupId;
    public $userName;
    public $userId;

    public function __construct($groupId, $userName, $userId = null)
    {
        $this->groupId = $groupId;
        $this->userName = $userName;
        $this->userId = $userId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel("group.typing.{$this->groupId}");
    }

}
