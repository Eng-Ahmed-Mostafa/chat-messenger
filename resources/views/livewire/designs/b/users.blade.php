<div>
    <div class="b-head">
        <h1>channels — {{ $users->count() + $groups->count() }}</h1>
        <a href="{{ route('create.group') }}" class="b-new">+ new group</a>
    </div>

    @if ($users->isEmpty() && $groups->isEmpty())
        <p class="b-empty">no other users connected</p>
    @else
        <ul class="b-list">
            @foreach ($groups as $i => $group)
                <li>
                    <a href="{{ route('chat.group', $group->id) }}" wire:navigate class="b-row is-group">
                        <span class="b-idx">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="b-name"># {{ $group->name }}</span>
                        <span class="b-meta">group</span>
                        <span class="b-state">·</span>
                    </a>
                </li>
            @endforeach
            @foreach ($users as $i => $user)
                <li>
                    <a href="{{ route('chat', $user->id) }}" wire:navigate class="b-row">
                        <span class="b-idx">{{ str_pad($groups->count() + $i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="b-name">{{ $user->name }}</span>
                        <span class="b-meta">dm</span>
                        <span class="b-state {{ $user->isOnline() ? 'on' : '' }}">{{ $user->isOnline() ? 'online' : 'offline' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
