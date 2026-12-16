<div>
    <div class="gr-head">
        <h1>Conversations</h1>
        <a class="gr-new" href="{{ route('create.group') }}">New group</a>
    </div>

    <div class="gr-grid">
        @foreach ($groups as $group)
            @php($preview = \App\Support\Conversations::groupPreview($group->id))
            <a class="gr-card" href="{{ route('chat.group', $group->id) }}" wire:navigate>
                <div class="gr-card-top">
                    <span class="gr-av">#</span>
                    <div>
                        <div class="gr-card-name">{{ $group->name }}</div>
                        <div class="gr-card-state">Group</div>
                    </div>
                </div>
                <p class="gr-card-prev">{{ $preview?->message ?? 'No messages yet' }}</p>
                <div class="gr-card-foot">
                    <span>{{ $preview ? $preview->created_at->diffForHumans() : 'New' }}</span>
                    <span class="gr-dot"></span>
                </div>
            </a>
        @endforeach

        @foreach ($users as $user)
            @php($preview = \App\Support\Conversations::directPreview($user->id))
            <a class="gr-card" href="{{ route('chat', $user->id) }}" wire:navigate>
                <div class="gr-card-top">
                    <span class="gr-av">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div>
                        <div class="gr-card-name">{{ $user->name }}</div>
                        <div class="gr-card-state">{{ $user->isOnline() ? 'Online' : 'Away' }}</div>
                    </div>
                </div>
                <p class="gr-card-prev">{{ $preview?->message ?? 'Say hello' }}</p>
                <div class="gr-card-foot">
                    <span>{{ $preview ? $preview->created_at->diffForHumans() : 'New' }}</span>
                    <span class="gr-dot {{ $user->isOnline() ? 'on' : '' }}"></span>
                </div>
            </a>
        @endforeach
    </div>
</div>
