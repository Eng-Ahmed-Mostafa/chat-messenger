@component('layouts.designs.c')
<div class="c-page">
<div class="c-head">
    <h1>Dashboard</h1>
    <a href="{{ route('users') }}" class="c-new">Open chats</a>
</div>
<div class="c-card">
    <div class="c-card-head">
        <div>
            <h2>{{ auth()->user()->name }}</h2>
            <p class="c-sub">Signed in and connected</p>
        </div>
    </div>
    <div class="c-stats">
        <div class="c-stat"><span class="c-stat-n">{{ $people }}</span><span class="c-stat-l">People</span></div>
        <div class="c-stat"><span class="c-stat-n">{{ $groups }}</span><span class="c-stat-l">Groups</span></div>
        <div class="c-stat"><span class="c-stat-n">{{ $messages }}</span><span class="c-stat-l">Messages</span></div>
    </div>
    <div class="c-sec">
        <h2>Where to next</h2>
        <p class="c-note">Everything else is one step from here.</p>
        <ul class="c-list" style="box-shadow:none;background:transparent;padding:0">
            <li><a class="c-row" href="{{ route('users') }}"><span class="c-initial">C</span><span class="c-name">Chats</span><span class="c-meta">{{ $people }} people</span></a></li>
            <li><a class="c-row" href="{{ route('create.group') }}"><span class="c-initial">+</span><span class="c-name">New group</span><span class="c-meta">Create</span></a></li>
            <li><a class="c-row" href="{{ route('profile') }}"><span class="c-initial">A</span><span class="c-name">Account</span><span class="c-meta">Manage</span></a></li>
        </ul>
    </div>
</div>
</div>
@endcomponent
