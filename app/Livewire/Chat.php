<?php

namespace App\Livewire;

use App\Livewire\Concerns\LimitsMessageSending;
use App\Models\User;
use App\Support\Typing;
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

    /**
     * True when the WebSocket is not connected, so the browser polls for new
     * messages instead of waiting for a push it will never receive.
     */
    public bool $fallbackPoll = false;
    protected $listeners = ['messageReceived', 'typingChanged', 'stoppedTyping', 'realtimeUnavailable', 'realtimeConnected'];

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

        // Sending ends the typing state: the other side must stop showing
        // "is typing..." now, not when the six second TTL runs out.
        $this->chatRepository->userStoppedTyping(Auth::id(), $this->receiverId);

        $message = $this->messageRepository->createMessage($this->receiverId, $this->newMessage);

        $this->chatMessages[] = $message;

        $this->messageRepository->sentMessage($message);

        $this->newMessage = '';

        $this->dispatch('scrollToLatest');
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

    /**
     * Called by the browser every few seconds while the WebSocket is down.
     */
    public function sync()
    {
        $this->messageReceived();
        $this->chatRepository->setOnline();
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
        $this->chatRepository->userStoppedTyping(Auth::id(), $this->receiverId);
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
            Typing::directKey(Auth::id(), $this->receiverId),
            Auth::id()
        );

        return view('livewire.chat', [
            'isGroup' => false,
            'title' => $this->receiverName,
            'group' => null,
            'receiverId' => $this->receiverId,
            'typingLabel' => Typing::label($typingNames),
            'hasMore' => $this->messageRepository->countMessages($this->receiverId) > count($this->chatMessages),
        ])->layout('layouts.app');
    }
}
