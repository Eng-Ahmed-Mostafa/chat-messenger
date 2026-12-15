<div wire:poll.60s="setOnline">
    <div class="c-head">
        <div>
            <p class="c-kicker">{{ $isGroup ? 'Group' : 'Direct message' }}</p>
            <h1>{{ $title }}</h1>
        </div>
        <a href="{{ route('users') }}" class="c-new" wire:navigate>All chats</a>
    </div>

    <div id="chat-box" class="c-thread">
        @if ($hasMore)
            <button type="button" wire:click="loadOlder" data-load-older class="c-older">Load older messages</button>
        @endif

        @foreach ($chatMessages as $msg)
            <article class="c-msg {{ $msg->sender_id === auth()->id() ? 'is-mine' : '' }}">
                <div class="c-msg-head">
                    <span class="c-speaker">{{ $msg->sender_id === auth()->id() ? 'You' : ($isGroup ? $msg->sender->name : $title) }}</span>
                    <span class="c-when">{{ $msg->created_at->diffForHumans() }}</span>
                </div>
                <div class="c-text">{{ $msg->message }}</div>
            </article>
        @endforeach

        <div id="typing-indicator" class="c-typing is-hidden">
            <span id="innerTypingIndicator">{{ $isGroup ? '' : $title . ' is typing...' }}</span>
        </div>
    </div>

    <form wire:submit.prevent="sendMessage" class="c-compose">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="Write a reply…" class="c-input">
        <button type="submit" class="c-send">Send →</button>
    </form>

    @error('newMessage')
        <p class="c-error">{{ $message }}</p>
    @enderror
</div>

@include('livewire.partials.chat-script', ['isGroup' => $isGroup, 'groupId' => $isGroup ? $group->id : null, 'receiverId' => $isGroup ? null : $receiverId])
