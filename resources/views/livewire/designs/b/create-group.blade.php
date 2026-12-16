<div class="b-head">
    <h1>New group</h1>
    <a href="{{ route('users') }}" class="b-new">All chats</a>
</div>
<div class="b-card">
    <div class="b-sec">
        @if (session()->has('success'))
            <p class="b-note">{{ session('success') }}</p>
        @endif
        <form wire:submit.prevent="save" class="b-form">
            <div>
                <label for="groupName">Group name</label>
                <input id="groupName" type="text" wire:model="groupName" placeholder="Design team">
                @error('groupName') <p class="b-err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label>Members</label>
                <div class="b-checks">
                    @foreach ($users as $user)
                        <label class="b-check"><input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}"><span>{{ $user->name }}</span></label>
                    @endforeach
                </div>
                @error('selectedUsers') <p class="b-err">{{ $message }}</p> @enderror
            </div>
            <button type="submit">Create group</button>
        </form>
    </div>
</div>
