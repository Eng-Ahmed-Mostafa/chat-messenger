<div class="a-pane" wire:poll.60s="setOnline">
    <header class="a-pane-head">
        <div>
            <h1 class="a-title">{{ $title }}</h1>
            <p class="a-sub">{{ $isGroup ? 'Group conversation' : 'Direct message' }}</p>
        </div>
        <a href="{{ route('users') }}" class="a-sub" wire:navigate>← All chats</a>
    </header>

    <div id="chat-box" class="a-thread">
        @if ($hasMore)
            <button type="button" wire:click="loadOlder" data-load-older class="a-older">Load older messages</button>
        @endif

        @foreach ($chatMessages as $msg)
            <div class="a-msg {{ $msg->sender_id === auth()->id() ? 'is-mine' : 'is-theirs' }}">
                @if ($isGroup && $msg->sender_id !== auth()->id())
                    <span class="a-speaker">{{ $msg->sender->name }}</span>
                @endif
                <div class="a-bubble">{{ $msg->message }}</div>
                <span class="a-when">{{ $msg->created_at->diffForHumans() }}</span>
            </div>
        @endforeach

        <div id="typing-indicator" class="a-typing is-hidden">
            <span id="innerTypingIndicator">{{ $isGroup ? '' : $title . ' يكتب الآن...' }}</span>
        </div>
    </div>

    <form wire:submit.prevent="sendMessage" class="a-compose">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="Write a message..." class="a-input">
        <button type="submit" class="a-send">Send</button>
    </form>

    @error('newMessage')
        <p class="a-error">{{ $message }}</p>
    @enderror
</div>

@include('livewire.partials.chat-script', ['isGroup' => $isGroup, 'groupId' => $isGroup ? $group->id : null, 'receiverId' => $isGroup ? null : $receiverId])
