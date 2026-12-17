<div wire:poll.5s>
    <div class="sp-empty">
        <div>
            <h2>Pick a conversation</h2>
            <p>Choose someone from the list and the thread opens here.</p>
        </div>
    </div>
    <div class="sp-mobile">
        <div class="sp-mhead">
            <h1 class="sp-mtitle">Chats</h1>
            <a class="sp-new" href="{{ route('create.group') }}">New group</a>
        </div>
        @include('partials.chat-list', ['people' => $users, 'groups' => $groups])
    </div>
</div>
