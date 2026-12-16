@component('layouts.designs.a')
<div class="a-page">
    <div class="a-pane">
        <div class="a-pane-head">
            <div>
                <h1 class="a-title">Dashboard</h1>
                <p class="a-sub">Signed in as {{ auth()->user()->name }}</p>
            </div>
            <a href="{{ route('users') }}" class="a-new">Open chats</a>
        </div>
        <div class="a-stats">
            <div class="a-stat"><span class="a-stat-n">{{ $people }}</span><span class="a-stat-l">People</span></div>
            <div class="a-stat"><span class="a-stat-n">{{ $groups }}</span><span class="a-stat-l">Groups</span></div>
            <div class="a-stat"><span class="a-stat-n">{{ $messages }}</span><span class="a-stat-l">Messages</span></div>
        </div>
        <div class="a-sec">
            <h2>Where to next</h2>
            <p class="a-note">Everything else is one step from here.</p>
            <ul class="a-list" style="padding-left:0;padding-right:0">
                <li><a class="a-row" href="{{ route('users') }}"><span class="a-avatar">CH</span><span class="a-row-body"><span class="a-row-name">Chats</span><span class="a-row-meta">{{ $people }} people, {{ $groups }} groups</span></span></a></li>
                <li><a class="a-row" href="{{ route('create.group') }}"><span class="a-avatar">+</span><span class="a-row-body"><span class="a-row-name">New group</span><span class="a-row-meta">Start a conversation with several people</span></span></a></li>
                <li><a class="a-row" href="{{ route('profile') }}"><span class="a-avatar">AC</span><span class="a-row-body"><span class="a-row-name">Account</span><span class="a-row-meta">Name, email and password</span></span></a></li>
            </ul>
        </div>
    </div>
</div>
@endcomponent
