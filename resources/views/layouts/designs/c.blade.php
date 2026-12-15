<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Chat') }}</title>
    @vite(['resources/css/designs/c.css', 'resources/js/app.js'])
</head>
<body class="ds-c">
    <header class="c-masthead">
        <a href="{{ route('dashboard') }}" class="c-wordmark">Correspondence</a>
        <nav class="c-nav">
            <a href="{{ route('users') }}" class="{{ request()->routeIs('users', 'chat', 'chat.group', 'create.group') ? 'is-active' : '' }}">Letters</a>
            <a href="{{ route('dashboard') }}">Today</a>
            <a href="{{ route('profile') }}">You</a>
        </nav>
    </header>
    <main class="c-main">{{ $slot }}</main>
</body>
</html>
