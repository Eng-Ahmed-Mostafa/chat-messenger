<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Chat') }}</title>
    @php
        $broadcastConnection = config('broadcasting.default');
        $broadcastConfig = config("broadcasting.connections.{$broadcastConnection}", []);
    @endphp
    <script>
        window.chatBroadcast = {
            broadcaster: @json($broadcastConnection),
            key: @json($broadcastConfig['key'] ?? null),
            cluster: @json($broadcastConfig['options']['cluster'] ?? null),
            wsHost: @json($broadcastConfig['options']['host'] ?? null),
            wsPort: @json((int) ($broadcastConfig['options']['port'] ?? 80)),
            wssPort: @json((int) ($broadcastConfig['options']['port'] ?? 443)),
            forceTLS: @json((bool) ($broadcastConfig['options']['useTLS'] ?? true)),
        };
    </script>
    @vite(['resources/css/chat.css', 'resources/js/app.js'])
</head>
<body class="app" data-user-id="{{ auth()->id() }}">
    <div class="sp">
        <aside class="sp-side">
            <div class="sp-top">
                <a href="{{ route('users') }}" class="sp-brand">Chat</a>
                <a href="{{ route('create.group') }}" class="sp-new">New group</a>
            </div>
            @livewire('chat-list')
            <div class="sp-foot">
                <span>{{ auth()->user()->name }}</span>
                <a href="{{ route('profile') }}">Account</a>
            </div>
        </aside>
        <main class="sp-main">{{ $slot }}</main>
    </div>
</body>
</html>
