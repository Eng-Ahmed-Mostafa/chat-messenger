<?php

use App\Livewire\Chat;
use App\Livewire\Users;
use App\Livewire\GroupChat;
use App\Livewire\CreateGroup;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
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