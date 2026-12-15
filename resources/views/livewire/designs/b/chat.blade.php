<div wire:poll.60s="setOnline">
    <div class="b-head">
        <h1>{{ $title }}</h1>
        <a href="{{ route('users') }}" class="b-new" wire:navigate>All chats</a>
    </div>

    <div id="chat-box" class="b-log">
        @if ($hasMore)
            <button type="button" wire:click="loadOlder" data-load-older class="b-older">Load older messages</button>
        @endif

        @foreach ($chatMessages as $msg)
            <div class="b-line {{ $msg->sender_id === auth()->id() ? 'is-mine' : '' }}">
                <span class="b-time">{{ $msg->created_at->format('H:i:s') }}</span>
                <span class="b-body">
                    <span class="b-sender">{{ $msg->sender_id === auth()->id() ? '' : ($isGroup ? $msg->sender->name : $title) }}</span>
                    <span class="b-text">{{ $msg->message }}</span>
                </span>
            </div>
        @endforeach

        <div id="typing-indicator" class="b-typing is-hidden">
            <span id="innerTypingIndicator">{{ $isGroup ? '' : $title . ' is typing...' }}</span>
        </div>
    </div>

    <form wire:submit.prevent="sendMessage" class="b-compose">
        <span class="b-prompt">&gt;</span>
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="Write a message..." class="b-input">
        <button type="submit" class="b-send">Send</button>
    </form>

    @error('newMessage')
        <p class="b-error">! {{ $message }}</p>
    @enderror
</div>

@include('livewire.partials.chat-script', ['isGroup' => $isGroup, 'groupId' => $isGroup ? $group->id : null, 'receiverId' => $isGroup ? null : $receiverId])
