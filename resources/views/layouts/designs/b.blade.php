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
    <header class="b-bar">
        <span class="b-brand">chat<span class="b-brand-dot">:</span>console</span>
        <nav class="b-nav">
            <a href="{{ route('users') }}" class="{{ request()->routeIs('users', 'chat', 'chat.group', 'create.group') ? 'is-active' : '' }}">channels</a>
            <a href="{{ route('dashboard') }}">status</a>
            <a href="{{ route('profile') }}">account</a>
        </nav>
        <div class="b-user">{{ auth()->user()->name }}<span class="b-caret">_</span></div>
    </header>
    <main class="b-main">{{ $slot }}</main>
</body>
</html>
