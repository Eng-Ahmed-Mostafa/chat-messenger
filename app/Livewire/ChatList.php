<?php

namespace App\Livewire;

use App\Support\Conversations;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * The conversation list in the sidebar.
 *
 * It used to be plain Blade rendered with the layout, so a group created while
 * the page was open only appeared after a full reload. As a component it can
 * re-render on a broadcast and, when the socket is not there, on its own poll.
 */
class ChatList extends Component
{
    public ?int $activeUserId = null;

    public ?int $activeGroupId = null;

    public function mount(): void
    {
        $this->activeUserId = Conversations::activeUserId();
        $this->activeGroupId = Conversations::activeGroupId();
    }

    /**
     * A new group, a new member or a new message: re-render the list.
     */
    #[On('conversationsChanged')]
    public function refreshList(): void
    {
        //
    }

    public function render()
    {
        return view('livewire.chat-list', [
            'people' => Conversations::people(),
            'groups' => Conversations::groups(),
        ]);
    }
}
