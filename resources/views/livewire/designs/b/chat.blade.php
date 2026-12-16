<div class="gr-focus" wire:poll.60s="setOnline">
    <header class="gr-focus-head">
        <a class="gr-back" href="{{ route('users') }}" wire:navigate>&#8592; All chats</a>
        <div>
            <h1>{{ $title }}</h1>
            <p>{{ $isGroup ? 'Group conversation' : 'Direct message' }}</p>
        </div>
    </header>

    <div id="chat-box" class="gr-thread">
        @if ($hasMore)
            <button type="button" wire:click="loadOlder" data-load-older class="gr-older">Load older messages</button>
        @endif

        @foreach ($chatMessages as $msg)
            <div class="gr-msg {{ $msg->sender_id === auth()->id() ? 'is-mine' : 'is-theirs' }}">
                @if ($isGroup && $msg->sender_id !== auth()->id())
                    <span class="gr-speaker">{{ $msg->sender->name }}</span>
                @endif
                <div class="gr-bubble">{{ $msg->message }}</div>
                <span class="gr-when">{{ $msg->created_at->diffForHumans() }}</span>
            </div>
        @endforeach

        <div id="typing-indicator" class="gr-typing is-hidden">
            <span id="innerTypingIndicator">{{ $isGroup ? '' : $title . ' is typing...' }}</span>
        </div>
    </div>

    <form wire:submit.prevent="sendMessage" class="gr-compose">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="Write a message..." class="gr-input">
        <button type="submit" class="gr-send">Send</button>
    </form>

    @error('newMessage')
        <p class="gr-err">{{ $message }}</p>
    @enderror

    @include('livewire.partials.chat-script', ['isGroup' => $isGroup, 'groupId' => $isGroup ? $group->id : null, 'receiverId' => $isGroup ? null : $receiverId])
</div>
