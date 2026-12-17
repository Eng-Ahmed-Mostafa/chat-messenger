<?php

namespace App\Livewire;

use App\Livewire\Concerns\LimitsMessageSending;
use App\Models\Group;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;
use App\Interface\Group\GroupInterFace;
use App\Interface\Message\MessageInterFace;
use App\Models\GroupMessage;
use App\Support\Typing;
use Illuminate\Support\Facades\Auth;

class GroupChat extends Component
{
    use LimitsMessageSending;

    #[Locked]
    public Group $group;

    public $chatMessages = [];
    public string $newMessage = '';
    public int $limit = 50;

    /**
     * True when the WebSocket is not connected, so the browser polls for new
     * messages instead of waiting for a push it will never receive.
     */
    public bool $fallbackPoll = false;
    protected $listeners = ['messageReceived', 'typingChanged', 'stoppedTyping', 'realtimeUnavailable', 'realtimeConnected'];
    protected GroupInterFace $groupRepository;
    protected MessageInterFace $messageRepository;

    public function boot(GroupInterFace $groupRepository, MessageInterFace $messageRepository)
    {
        $this->groupRepository = $groupRepository;
        $this->messageRepository = $messageRepository;
    }

    public function mount($groupId)
    {
        $this->group = $this->groupRepository->getGroupById($groupId);

        $this->ensureMember();

        $this->messageReceived();
    }

    public function sendMessage()
    {
        $this->ensureMember();

        $this->newMessage = trim($this->newMessage);

        $this->validate([
            'newMessage' => ['required', 'string', 'max:5000'],
        ]);

        if (! $this->ensureCanSendMessages()) {
            return;
        }

        // Sending ends the typing state: the rest of the group must stop
        // showing "is typing..." now, not when the six second TTL runs out.
        $this->groupRepository->groupStoppedTyping($this->group->id);

        $message = $this->messageRepository->createGroupMessage($this->group->id, $this->newMessage);

        $this->chatMessages[] = $message;

        $this->messageRepository->sentGroupMessage($message);
        $this->newMessage = '';

        $this->dispatch('scrollToLatest');
    }

    public function loadOlder()
    {
        $this->ensureMember();

        $this->limit += 50;

        $this->messageReceived();
    }

    #[Renderless]
    public function typing()
    {
        $this->ensureMember();

        $this->groupRepository->groupTyping($this->group->id);
    }

    public function messageReceived()
    {
        $this->chatMessages = $this->messageRepository->getGroupMessages($this->group->id, $this->limit);
    }

    /**
     * Called by the browser every few seconds while the WebSocket is down.
     */
    public function sync()
    {
        $this->ensureMember();

        $this->messageReceived();
    }

    /**
     * A typing event arrived (or expired): re-render so the indicator follows.
     */
    public function typingChanged()
    {
        //
    }

    /**
     * The box was emptied, the person stopped typing, or the message went out.
     */
    #[Renderless]
    public function stoppedTyping()
    {
        $this->ensureMember();

        $this->groupRepository->groupStoppedTyping($this->group->id);
    }

    public function realtimeUnavailable()
    {
        $this->fallbackPoll = true;
    }

    public function realtimeConnected()
    {
        $this->fallbackPoll = false;
    }

    public function render()
    {
        $typingNames = Typing::names(
            Typing::groupKey($this->group->id),
            Auth::id()
        );

        return view('livewire.chat', [
            'isGroup' => true,
            'title' => $this->group->name,
            'group' => $this->group,
            'receiverId' => null,
            'typingLabel' => Typing::label($typingNames),
            'hasMore' => $this->messageRepository->countGroupMessages($this->group->id) > count($this->chatMessages),
        ])->layout('layouts.app');
    }

    /**
     * Every action re-checks membership: mount() only runs on the first load,
     * so a page left open after being removed from the group would otherwise
     * still be able to post.
     */
    private function ensureMember(): void
    {
        if (! $this->group->users()->where('users.id', Auth::id())->exists()) {
            abort(403);
        }
    }
}
