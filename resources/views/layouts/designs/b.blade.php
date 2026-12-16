<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Chat') }}</title>
    @vite(['resources/css/designs/b.css', 'resources/js/app.js'])
</head>
<body class="ds-b">
    <header class="gr-bar">
        <a href="{{ route('users') }}" class="gr-brand">Chat</a>
        <nav class="gr-nav">
            <a href="{{ route('users') }}">Conversations</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile') }}">Account</a>
        </nav>
        <span class="gr-me">{{ auth()->user()->name }}</span>
    </header>
    <main class="gr-main {{ request()->routeIs('chat', 'chat.group') ? 'is-thread' : '' }}">{{ $slot }}</main>
</body>
</html>
