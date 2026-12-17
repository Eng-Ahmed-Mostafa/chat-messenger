<div wire:poll.5s>
    @include('partials.chat-list', [
        'people' => $people,
        'groups' => $groups,
        'activeUserId' => $activeUserId,
        'activeGroupId' => $activeGroupId,
    ])
</div>
