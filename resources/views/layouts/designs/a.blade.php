<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Chat') }}</title>
    @vite(['resources/css/designs/a.css', 'resources/js/app.js'])
</head>
<body class="ds-a">
    <div class="a-shell">
        <aside class="a-rail">
            <a href="{{ route('dashboard') }}" class="a-mark" aria-label="Home">◆</a>
            <nav class="a-rail-nav">
                <a href="{{ route('users') }}" class="a-rail-link {{ request()->routeIs('users', 'chat', 'chat.group', 'create.group') ? 'is-active' : '' }}" title="Chats">CH</a>
                <a href="{{ route('dashboard') }}" class="a-rail-link" title="Dashboard">DB</a>
                <a href="{{ route('profile') }}" class="a-rail-link" title="Profile">AC</a>
            </nav>
            <a href="{{ route('profile') }}" class="a-rail-link" title="Account">AC</a>
        </aside>
        <main class="a-main">{{ $slot }}</main>
    </div>
</body>
</html>
