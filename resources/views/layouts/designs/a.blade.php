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
    @php($people = \App\Support\Conversations::people())
    @php($groups = \App\Support\Conversations::groups())
    <div class="sp">
        <aside class="sp-side">
            <div class="sp-top">
                <a href="{{ route('users') }}" class="sp-brand">Chat</a>
                <a href="{{ route('create.group') }}" class="sp-new">New group</a>
            </div>
            @include('designs.a._list', ['people' => $people, 'groups' => $groups])
            <div class="sp-foot">
                <span>{{ auth()->user()->name }}</span>
                <a href="{{ route('profile') }}">Account</a>
            </div>
        </aside>
        <main class="sp-main">{{ $slot }}</main>
    </div>
</body>
</html>
