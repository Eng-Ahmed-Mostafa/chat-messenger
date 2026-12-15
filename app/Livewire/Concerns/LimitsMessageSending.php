<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

trait LimitsMessageSending
{
    /**
     * Allow 20 messages a minute per user, shared across direct and group chats.
     */
    protected function ensureCanSendMessages(): bool
    {
        $key = 'send-message:'.Auth::id();

        if (RateLimiter::tooManyAttempts($key, 20)) {
            $seconds = RateLimiter::availableIn($key);

            $this->addError('newMessage', "You're sending messages too quickly. Try again in {$seconds} seconds.");

            return false;
        }

        RateLimiter::hit($key, 60);

        return true;
    }
}
