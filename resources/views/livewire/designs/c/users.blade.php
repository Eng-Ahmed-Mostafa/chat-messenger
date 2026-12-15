<div>
    <div class="c-head">
        <h1>Chats</h1>
        <a href="{{ route('create.group') }}" class="c-new">New group</a>
    </div>
    <p class="c-kicker">{{ $users->count() }} people · {{ $groups->count() }} {{ $groups->count() === 1 ? 'group' : 'groups' }}</p>

    @if ($users->isEmpty() && $groups->isEmpty())
        <p class="c-empty">Nobody else has joined yet.</p>
    @else
        <ul class="c-list">
            @foreach ($groups as $group)
                <li>
                    <a href="{{ route('chat.group', $group->id) }}" wire:navigate class="c-row is-group">
                        <span class="c-initial">§</span>
                        <span class="c-name">{{ $group->name }}</span>
                        <span class="c-meta">Group</span>
                    </a>
                </li>
            @endforeach
            @foreach ($users as $user)
                <li>
                    <a href="{{ route('chat', $user->id) }}" wire:navigate class="c-row">
                        <span class="c-initial">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="c-name">{{ $user->name }}</span>
                        <span class="c-meta">{{ $user->isOnline() ? 'Online' : 'Away' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
