<?php

namespace App\Livewire;

use App\Interface\User\UserInterFace;
use App\Support\Design;
use Livewire\Component;

class Users extends Component
{
    public string $q = '';

    protected UserInterFace $userRepository;

    public function boot(UserInterFace $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function render()
    {
        $groups = $this->userRepository->getAuthGroups();
        $users = $this->userRepository->getAnotherUsers();
        return view('livewire.designs.'.Design::current().'.users', compact('users', 'groups'))
            ->layout('layouts.designs.'.Design::current());
    }
}
