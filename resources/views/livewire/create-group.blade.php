<div class="a-page">
    <div class="a-pane">
        <div class="a-pane-head">
            <div>
                <h1 class="a-title">New group</h1>
                <p class="a-sub">Name it, then pick who joins</p>
            </div>
            <a href="{{ route('users') }}" class="a-new">All chats</a>
        </div>
        <div class="a-sec">
            @if (session()->has('success'))
                <p class="a-note">{{ session('success') }}</p>
            @endif
            <form wire:submit.prevent="save" class="a-form">
                <div>
                    <label for="groupName">Group name</label>
                    <input id="groupName" type="text" wire:model="groupName" placeholder="Design team">
                    @error('groupName') <p class="a-err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label>Members</label>
                    <div class="a-checks">
                        @foreach ($users as $user)
                            <label class="a-check"><input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}"><span>{{ $user->name }}</span></label>
                        @endforeach
                    </div>
                    @error('selectedUsers') <p class="a-err">{{ $message }}</p> @enderror
                </div>
                <button type="submit">Create group</button>
            </form>
        </div>
    </div>
</div>
