<?php

namespace App\Livewire;

use App\Livewire\Concerns\LimitsMessageSending;
use App\Models\Group;
use App\Support\Design;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;
use App\Interface\Group\GroupInterFace;
use App\Interface\Message\MessageInterFace;
use App\Models\GroupMessage;
use Illuminate\Support\Facades\Auth;

class GroupChat extends Component
{
    use LimitsMessageSending;

    #[Locked]
    public Group $group;

    public $chatMessages = [];
    public string $newMessage = '';
    public int $limit = 50;
    protected $listeners = ['messageReceived'];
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

        $message = $this->messageRepository->createGroupMessage($this->group->id, $this->newMessage);

        $this->chatMessages[] = $message;

        $this->messageRepository->sentGroupMessage($message);
        $this->newMessage = '';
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

    public function render()
    {
        $design = Design::current();

        return view('livewire.designs.'.$design.'.chat', [
            'isGroup' => true,
            'title' => $this->group->name,
            'group' => $this->group,
            'receiverId' => null,
            'hasMore' => $this->messageRepository->countGroupMessages($this->group->id) > count($this->chatMessages),
        ])->layout('layouts.designs.'.$design);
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
