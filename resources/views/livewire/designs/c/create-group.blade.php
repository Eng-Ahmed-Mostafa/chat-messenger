<div class="c-head">
    <h1>New group</h1>
    <a href="{{ route('users') }}" class="c-new">All chats</a>
</div>
<div class="c-card">
    <div class="c-sec">
        @if (session()->has('success'))
            <p class="c-note">{{ session('success') }}</p>
        @endif
        <form wire:submit.prevent="save" class="c-form">
            <div>
                <label for="groupName">Group name</label>
                <input id="groupName" type="text" wire:model="groupName" placeholder="Design team">
                @error('groupName') <p class="c-err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Members</label>
                <div class="c-checks">
                    @foreach ($users as $user)
                        <label class="c-check"><input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}"><span>{{ $user->name }}</span></label>
                    @endforeach
                </div>
                @error('selectedUsers') <p class="c-err">{{ $message }}</p> @enderror
            </div>
            <button type="submit">Create group</button>
        </form>
    </div>
</div>
