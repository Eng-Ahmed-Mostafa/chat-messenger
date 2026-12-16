<div class="sf-home">
    <h1 class="sf-title">Who do you want to talk to?</h1>

    <div class="sf-search">
        <input type="search" wire:model.live.debounce.250ms="q" placeholder="Search people and groups" autofocus>
    </div>

    <p class="sf-hint">{{ $users->count() }} people &middot; {{ $groups->count() }} groups &middot; <a href="{{ route('create.group') }}">New group</a></p>

    @php($term = trim(mb_strtolower($q ?? '')))
    <div class="sf-results">
        @foreach ($groups as $group)
            @continue($term !== '' && !str_contains(mb_strtolower($group->name), $term))
            <a class="sf-row" href="{{ route('chat.group', $group->id) }}" wire:navigate>
                <span class="sf-av">#</span>
                <span class="sf-name">{{ $group->name }}</span>
                <span class="sf-meta">Group</span>
            </a>
        @endforeach
        @foreach ($users as $user)
            @continue($term !== '' && !str_contains(mb_strtolower($user->name), $term))
            <a class="sf-row" href="{{ route('chat', $user->id) }}" wire:navigate>
                <span class="sf-av">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="sf-name">{{ $user->name }}</span>
                <span class="sf-meta">{{ $user->isOnline() ? 'Online' : 'Away' }}</span>
            </a>
        @endforeach
    </div>
</div>
