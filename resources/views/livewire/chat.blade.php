<div class="sp-chat" id="chat-root"
     data-my-id="{{ auth()->id() }}"
     data-is-group="{{ $isGroup ? 'true' : 'false' }}"
     data-group-id="{{ $isGroup ? $group->id : '' }}"
     data-receiver-id="{{ $isGroup ? '' : $receiverId }}"
     wire:poll.60s="sync">
    <header class="sp-head">
        <a href="{{ route('users') }}" class="sp-back" wire:navigate aria-label="All chats">&#8592;</a>
        <div>
            <h1>{{ $title }}</h1>
            <p>{{ $isGroup ? 'Group conversation' : 'Direct message' }}</p>
        </div>
    </header>

    <div id="chat-box" class="sp-thread">
        @if (count($chatMessages) === 0)
            <div class="sp-thread-empty">
                <strong>No messages yet</strong>
                {{ $isGroup ? 'Send the first message to this group.' : 'Say hello to ' . $title . '.' }}
            </div>
        @endif
        @if ($hasMore)
            <button type="button" wire:click="loadOlder" data-load-older class="sp-older">Load older messages</button>
        @endif

        @php($thread = collect($chatMessages)->values())
        @php($lastIndex = $thread->count() - 1)

        @foreach ($thread as $index => $msg)
            @php($previous = $index > 0 ? $thread[$index - 1] : null)
            @php($following = $index < $lastIndex ? $thread[$index + 1] : null)
            {{-- A run is consecutive messages from one sender: the name sits on its first
                 message and the time on its last one, so a burst reads as one block. --}}
            @php($startsRun = $previous === null || $previous->sender_id !== $msg->sender_id)
            @php($endsRun = $following === null || $following->sender_id !== $msg->sender_id)

            <div class="sp-msg {{ $msg->sender_id === auth()->id() ? 'is-mine' : 'is-theirs' }} {{ $startsRun ? 'is-run-first' : '' }} {{ $endsRun ? 'is-run-last' : '' }}">
                @if ($isGroup && $msg->sender_id !== auth()->id() && $startsRun)
                    <span class="sp-speaker">{{ $msg->sender->name }}</span>
                @endif
                <div class="sp-bubble">{{ $msg->message }}</div>
                @if ($endsRun)
                    <span class="sp-when">{{ $msg->created_at->diffForHumans() }}</span>
                @endif
            </div>
        @endforeach

        <div id="typing-indicator" class="sp-typing {{ $typingLabel === '' ? 'is-hidden' : '' }}">
            <span id="innerTypingIndicator">{{ $typingLabel }}</span>
        </div>
    </div>

    <form wire:submit.prevent="sendMessage" class="sp-compose">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="Write a message..." class="sp-input">
        <button type="submit" class="sp-send">Send</button>
    </form>

    @error('newMessage')
        <p class="sp-err">{{ $message }}</p>
    @enderror

</div>
