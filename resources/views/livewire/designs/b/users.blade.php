<div>
    <div class="b-head">
        <h1>Chats</h1>
        <a href="{{ route('create.group') }}" class="b-new">New group</a>
    </div>

    @if ($users->isEmpty() && $groups->isEmpty())
        <p class="b-empty">Nobody else has joined yet.</p>
    @else
        <ul class="b-list">
            @foreach ($groups as $i => $group)
                <li>
                    <a href="{{ route('chat.group', $group->id) }}" wire:navigate class="b-row is-group">
                        <span class="b-idx">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="b-name"># {{ $group->name }}</span>
                        <span class="b-meta">Group</span>
                        <span class="b-state">·</span>
                    </a>
                </li>
            @endforeach
            @foreach ($users as $i => $user)
                <li>
                    <a href="{{ route('chat', $user->id) }}" wire:navigate class="b-row">
                        <span class="b-idx">{{ str_pad($groups->count() + $i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="b-name">{{ $user->name }}</span>
                        <span class="b-meta">Direct</span>
                        <span class="b-state {{ $user->isOnline() ? 'on' : '' }}">{{ $user->isOnline() ? 'Online' : 'Away' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
