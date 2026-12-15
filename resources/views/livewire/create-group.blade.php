<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-2xl shadow">
    <div class="flex justify-between items-center">
        <h1 class="grow font-bold text-3xl">Create Group</h1>
        <a href="{{ route('users') }}" class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
            List
        </a>
    </div>


    @if (session()->has('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Group Name</label>
            <input wire:model="groupName" type="text"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            @error('groupName')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Select Users</label>
            <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto border p-2 rounded-lg">
                @foreach ($users as $user)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}">
                        <span>{{ $user->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('selectedUsers')
                <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
            Create Group
        </button>
    </form>
</div>
