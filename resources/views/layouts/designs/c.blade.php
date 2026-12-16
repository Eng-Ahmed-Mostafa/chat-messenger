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
    <header class="sf-bar">
        <a href="{{ route('users') }}" class="sf-brand">Chat</a>
        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile') }}">Account</a>
        </nav>
    </header>
    <main class="sf-main">
        @if (request()->routeIs('chat', 'chat.group'))
            @include('designs.c._backdrop')
        @endif
        {{ $slot }}
    </main>
</body>
</html>
