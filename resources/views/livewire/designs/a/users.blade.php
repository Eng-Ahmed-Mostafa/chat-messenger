<div class="a-pane">
    <header class="a-pane-head">
        <div>
            <h1 class="a-title">Chats</h1>
            <p class="a-sub">{{ $users->count() }} people · {{ $groups->count() }} {{ $groups->count() === 1 ? 'group' : 'groups' }}</p>
        </div>
        <a href="{{ route('create.group') }}" class="a-new">New group</a>
    </header>

    @if ($users->isEmpty() && $groups->isEmpty())
        <p class="a-empty">Nobody else has joined yet.</p>
    @else
        <ul class="a-list">
            @foreach ($groups as $group)
                <li>
                    <a href="{{ route('chat.group', $group->id) }}" wire:navigate class="a-row">
                        <span class="a-avatar">#</span>
                        <span class="a-row-body">
                            <span class="a-row-name">{{ $group->name }}</span>
                            <span class="a-row-meta">Group conversation</span>
                        </span>
                    </a>
                </li>
            @endforeach
            @foreach ($users as $user)
                <li>
                    <a href="{{ route('chat', $user->id) }}" wire:navigate class="a-row">
                        <span class="a-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="a-row-body">
                            <span class="a-row-name">{{ $user->name }}</span>
                            <span class="a-row-meta">{{ $user->isOnline() ? 'Online now' : 'Away' }}</span>
                        </span>
                        <span class="a-dot {{ $user->isOnline() ? 'on' : '' }}"></span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
