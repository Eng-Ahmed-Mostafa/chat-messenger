<x-guest-layout>
    <div class="ds-auth-head">
        <h1>Page not found</h1>
        <p>This page does not exist. It may have been moved or deleted.</p>
    </div>

    <div class="ds-actions">
        @auth
            <a class="a-btn" href="{{ route('users') }}">Back to chats</a>
        @else
            <a class="a-btn" href="{{ route('login') }}">Sign in</a>
        @endauth
    </div>
</x-guest-layout>
