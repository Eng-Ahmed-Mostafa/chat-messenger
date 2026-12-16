<x-guest-layout>
    <div class="ds-auth-head">
        <h1>Start a conversation</h1>
        <p>Direct messages and group conversations, delivered live.</p>
    </div>

    <p class="a-note">Sign in to pick up where you left off, or create an account and start a conversation.</p>

    <div class="ds-actions">
        <a class="a-btn" href="{{ route('login') }}">Log in</a>
        @if (Route::has('register'))
            <a class="a-btn a-ghost" href="{{ route('register') }}">Create an account</a>
        @endif
    </div>
</x-guest-layout>
