<div wire:poll.60s="setOnline">
    <div class="sf-scrim"></div>

    <aside class="sf-sheet">
        <header class="sf-sheet-head">
            <div>
                <h1>{{ $title }}</h1>
                <p>{{ $isGroup ? 'Group conversation' : 'Direct message' }}</p>
            </div>
            <a class="sf-close" href="{{ route('users') }}" wire:navigate aria-label="Close">&#215;</a>
        </header>

        <div id="chat-box" class="sf-thread">
            @if ($hasMore)
                <button type="button" wire:click="loadOlder" data-load-older class="sf-older">Load older messages</button>
            @endif

            @foreach ($chatMessages as $msg)
                <div class="sf-msg {{ $msg->sender_id === auth()->id() ? 'is-mine' : 'is-theirs' }}">
                    @if ($isGroup && $msg->sender_id !== auth()->id())
                        <span class="sf-speaker">{{ $msg->sender->name }}</span>
                    @endif
                    <div class="sf-bubble">{{ $msg->message }}</div>
                    <span class="sf-when">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
            @endforeach

            <div id="typing-indicator" class="sf-typing is-hidden">
                <span id="innerTypingIndicator">{{ $isGroup ? '' : $title . ' is typing...' }}</span>
            </div>
        </div>

        <form wire:submit.prevent="sendMessage" class="sf-compose">
            <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
                placeholder="Write a message..." class="sf-input">
            <button type="submit" class="sf-send">Send</button>
        </form>

        @error('newMessage')
            <p class="sf-err">{{ $message }}</p>
        @enderror
    </aside>

    @include('livewire.partials.chat-script', ['isGroup' => $isGroup, 'groupId' => $isGroup ? $group->id : null, 'receiverId' => $isGroup ? null : $receiverId])
</div>
