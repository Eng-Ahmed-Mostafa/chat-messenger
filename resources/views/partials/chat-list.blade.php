<div class="sp-scroll">
    @if ($groups->isNotEmpty())
        <div class="sp-label">Groups</div>
        @foreach ($groups as $group)
            @php($preview = \App\Support\Conversations::groupPreview($group->id))
            <a href="{{ route('chat.group', $group->id) }}" wire:navigate
               class="sp-item {{ \App\Support\Conversations::activeGroupId() === $group->id ? 'is-active' : '' }}">
                <span class="sp-av">#</span>
                <span class="sp-item-body">
                    <span class="sp-item-name">{{ $group->name }}</span>
                    <span class="sp-item-prev">{{ $preview?->message ?? 'No messages yet' }}</span>
                </span>
            </a>
        @endforeach
    @endif
    <div class="sp-label">Direct messages</div>
    @foreach ($people as $person)
        @php($preview = \App\Support\Conversations::directPreview($person->id))
        <a href="{{ route('chat', $person->id) }}" wire:navigate
           class="sp-item {{ \App\Support\Conversations::activeUserId() === $person->id ? 'is-active' : '' }}">
            <span class="sp-av">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
            <span class="sp-item-body">
                <span class="sp-item-name">{{ $person->name }}</span>
                <span class="sp-item-prev">{{ $preview?->message ?? 'Say hello' }}</span>
            </span>
        </a>
    @endforeach
</div>
