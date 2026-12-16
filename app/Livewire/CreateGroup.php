<?php

namespace App\Livewire;

use App\Interface\Group\GroupInterFace;
use App\Interface\User\UserInterFace;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateGroup extends Component
{
    public string $groupName;
    public array $selectedUsers = [];
    protected UserInterFace $userRepository;
    protected GroupInterFace $groupRepository;

    public function boot(UserInterFace $userRepository, GroupInterFace $groupRepository)
    {
        $this->userRepository = $userRepository;
        $this->groupRepository = $groupRepository;
    }

    public function rules()
    {
        return [
            'groupName' => 'required|string|max:255',
            'selectedUsers' => 'required|array|min:1',
            'selectedUsers.*' => 'integer|exists:users,id',
        ];
    }

    public function save()
    {
        $this->validate();

        $userIds = [...$this->selectedUsers, Auth::id()];


        $group = $this->groupRepository->createGroup($this->groupName);
        $this->groupRepository->addUsersToGroup($group->id, $userIds);

        session()->flash('success', 'تم إنشاء المجموعة بنجاح!');
        $this->reset(['groupName', 'selectedUsers']);
    }



    public function render()
    {
        $users = $this->userRepository->getAnotherUsers();
        $design = \App\Support\Design::current();
        return view('livewire.designs.'.$design.'.create-group', compact('users'))
            ->layout('layouts.designs.'.$design);
    }
}
