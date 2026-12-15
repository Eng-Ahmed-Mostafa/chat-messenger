<?php

namespace App\Livewire;

use App\Livewire\Concerns\LimitsMessageSending;
use App\Models\User;
use App\Support\Design;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;
use App\Interface\Chat\ChatInterFace;
use App\Interface\Message\MessageInterFace;
use Illuminate\Support\Facades\Auth;

class Chat extends Component
{
    use LimitsMessageSending;

    #[Locked]
    public int $receiverId;

    #[Locked]
    public string $receiverName = '';

    public $chatMessages = [];
    public string $newMessage = '';
    public int $limit = 50;
    protected $listeners = ['messageReceived'];

    protected MessageInterFace $messageRepository;
    protected ChatInterFace $chatRepository;

    public function boot(MessageInterFace $messageRepository, ChatInterFace $chatRepository)
    {
        $this->messageRepository = $messageRepository;
        $this->chatRepository = $chatRepository;
    }

    public function mount($receiverId)
    {
        $this->receiverId = (int) $receiverId;
        $this->receiverName = User::findOrFail($this->receiverId)->name;
        $this->messageReceived();
        $this->chatRepository->setOnline();
    }

    public function sendMessage()
    {
        $this->newMessage = trim($this->newMessage);

        $this->validate([
            'newMessage' => ['required', 'string', 'max:5000'],
        ]);

        if (! $this->ensureCanSendMessages()) {
            return;
        }

        $message = $this->messageRepository->createMessage($this->receiverId, $this->newMessage);

        $this->chatMessages[] = $message;

        $this->messageRepository->sentMessage($message);

        $this->newMessage = '';
    }

    public function loadOlder()
    {
        $this->limit += 50;

        $this->messageReceived();
    }

    #[Renderless]
    public function typing()
    {
        $this->chatRepository->userTyping(Auth::id(), $this->receiverId);
    }

    #[Renderless]
    public function setOnline()
    {
        $this->chatRepository->setOnline();
    }

    #[Renderless]
    public function setOffline()
    {
        $this->chatRepository->setOffline();
    }

    public function messageReceived()
    {
        $this->chatMessages = $this->messageRepository->getMessages($this->receiverId, $this->limit);
    }


    public function render()
    {
        $design = Design::current();

        return view('livewire.designs.'.$design.'.chat', [
            'isGroup' => false,
            'title' => $this->receiverName,
            'group' => null,
            'receiverId' => $this->receiverId,
            'hasMore' => $this->messageRepository->countMessages($this->receiverId) > count($this->chatMessages),
        ])->layout('layouts.designs.'.$design);
    }
}
