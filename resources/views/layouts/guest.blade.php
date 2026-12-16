@php($d = \App\Support\Design::current())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Chat') }}</title>
    @vite(["resources/css/designs/{$d}.css", 'resources/js/app.js'])
</head>
<body class="ds-{{ $d }}">
    <div class="{{ $d }}-authwrap">
        <a href="{{ route('login') }}" class="{{ $d }}-authbrand">Chat</a>
        <div class="{{ $d }}-authcard ds-form">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
