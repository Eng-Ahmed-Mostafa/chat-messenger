<?php

use App\Livewire\Chat;
use App\Livewire\Users;
use App\Livewire\GroupChat;
use App\Livewire\CreateGroup;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use App\Support\Design;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('dashboard', function () {
    return view('designs.'.Design::current().'.dashboard', [
        'people' => User::where('id', '!=', auth()->id())->count(),
        'groups' => Group::count(),
        'messages' => Message::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('profile', fn () => view('designs.'.Design::current().'.profile'))
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function() {
    Route::get('users',Users::class)->name('users');
    Route::get('chat/{receiverId}', Chat::class)->name('chat');

    // groups 
    Route::get('create/group', CreateGroup::class)->name('create.group');
    Route::get('/groups/{groupId}/chat', GroupChat::class)->name('chat.group');

});