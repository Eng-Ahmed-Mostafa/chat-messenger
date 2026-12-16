<x-guest-layout>
    <div class="ds-auth-head">
        <h1>No access</h1>
        <p>You are not a member of this conversation, so there is nothing to show here.</p>
    </div>

    <div class="ds-actions">
        @auth
            <a class="a-btn" href="{{ route('users') }}">Back to chats</a>
        @else
            <a class="a-btn" href="{{ route('login') }}">Sign in</a>
        @endauth
    </div>
</x-guest-layout>
