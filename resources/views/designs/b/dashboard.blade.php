@component('layouts.designs.b')
<div class="b-head">
    <h1>Dashboard</h1>
    <a href="{{ route('users') }}" class="b-new">Open chats</a>
</div>
<div class="b-card">
    <div class="b-card-head">
        <div>
            <h2>{{ auth()->user()->name }}</h2>
            <p class="b-sub">Signed in and connected</p>
        </div>
    </div>
    <div class="b-stats">
        <div class="b-stat"><span class="b-stat-n">{{ $people }}</span><span class="b-stat-l">People</span></div>
        <div class="b-stat"><span class="b-stat-n">{{ $groups }}</span><span class="b-stat-l">Groups</span></div>
        <div class="b-stat"><span class="b-stat-n">{{ $messages }}</span><span class="b-stat-l">Messages</span></div>
    </div>
    <div class="b-sec">
        <h2>Where to next</h2>
        <p class="b-note">Everything else is one step from here.</p>
        <ul class="b-list" style="box-shadow:none;border:0;background:transparent;padding:0">
            <li><a class="b-row" href="{{ route('users') }}"><span class="b-idx">01</span><span class="b-name">Chats</span><span class="b-meta">Open</span></a></li>
            <li><a class="b-row" href="{{ route('create.group') }}"><span class="b-idx">02</span><span class="b-name">New group</span><span class="b-meta">Create</span></a></li>
            <li><a class="b-row" href="{{ route('profile') }}"><span class="b-idx">03</span><span class="b-name">Account</span><span class="b-meta">Manage</span></a></li>
        </ul>
    </div>
</div>
@endcomponent
