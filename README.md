# Chat Messenger

A real-time chat application built with Laravel 11, Livewire 3 and Laravel Reverb. One-to-one conversations and group chats, with typing indicators, online/offline presence, and messages that arrive without a page refresh.

## Features

- **One-to-one chat** - pick a user from the user list, open a private conversation, and send messages that are stored and delivered to the other side.
- **Group chat** - create a group, choose its members, and chat in a shared channel; channel authorization checks that the user actually belongs to the group.
- **Typing indicators** - a typing event reaches the other participant, or the whole group.
- **Presence** - the client reports online and offline state so the user list can show who is around.
- **Livewire components** - `Users`, `Chat`, `CreateGroup` and `GroupChat` hold the UI state, and the pages update without a reload.
- **Repository pattern** - chat, message, group and user data access sit behind interfaces (`ChatInterFace`, `MessageInterFace`, `GroupInterFace`, `UserInterFace`) bound to repositories in a service provider, so the components depend on contracts rather than Eloquent.
- **Channel authorization** - `routes/channels.php` authorizes every private channel by comparing the authenticated user with the channel participants.

## Stack

| | |
|---|---|
| Language | PHP 8.2+ |
| Framework | Laravel 11 (`laravel/framework ^11.31`) |
| UI | Livewire 3.4 + Volt 1.7, Blade, Tailwind CSS 3 |
| Real time | Laravel Reverb 1 (Pusher protocol), laravel-echo 2, pusher-js 8 |
| Auth | Laravel Breeze (Blade) |
| Build | Vite 6 |
| Tests | PHPUnit 11 |

## How it works

- **Direct messages** live in `messages` (`sender_id`, `receiver_id`, `message`); groups use `groups`, `group_user` and `group_messages`.
- **Events** - `SentMessage` and `UserTyping` for direct chats, `GroupMessageSent` and `GroupTyping` for groups. They implement `ShouldBroadcastNow`, so a queue worker is never needed.
- **Channels** - `chat.{senderId}.{receiverId}`, `typing.{typerId}.{receiverId}`, `group.{groupId}` and `group.typing.{groupId}`.
- **Delivery** - the message is written to the database first, then pushed over the socket. If the socket is not there, the page still keeps up through polling (see below).

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions
- Composer 2
- Node 18 or newer with npm
- SQLite (the default, nothing to install) or MySQL

## Running locally

```bash
git clone https://github.com/Eng-Ahmed-Mostafa/chat-messenger.git
cd chat-messenger
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
npm install
npm run build
php artisan config:clear
php artisan migrate
php artisan serve
```

Open http://localhost:8000 and register two accounts in two browsers, or in one normal window and one private window, so you can send between them.

What each step is for:

- `.env` is not in this repository and must never be committed. It is listed in `.gitignore`, and `.env.example` is the template you copy from.
- `npm run build` is not optional. The browser JavaScript that subscribes to the WebSocket and runs the polling fallback lives in `public/build`, which is not in the repository either. Run it again after any change under `resources/` or any `VITE_*` value in `.env`, because Vite bakes those values into the bundle at build time.
- `php artisan config:clear` makes Laravel re-read `.env` when a cached config exists.
- `touch database/database.sqlite` is for the default SQLite setup. For MySQL, set `DB_CONNECTION=mysql` plus `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env` instead, and skip the touch.

## Sending and receiving

Sending always works. The message is written to the database and shown to the sender before anything is broadcast, and a broadcast that fails is logged rather than failing the request.

Receiving does not depend on a WebSocket server. Two fallbacks keep the page current:

- `resources/js/chat.js` polls every 4 seconds while the Echo connection is not connected.
- The chat component also re-renders on a 60 second Livewire poll, which works even without the built JavaScript.

So `php artisan serve` on its own is enough to test: send from one browser and the message appears in the other within a few seconds. If it only appears after a manual refresh, the build step above has not been run for the current code.

## Instant delivery with Reverb (optional)

Reverb replaces the few second poll with an instant push. It is optional, and the app works without it.

```bash
php artisan reverb:start
```

Keep that terminal open while you use the app. `.env.example` already contains the Reverb block with local placeholder values:

```
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=1
REVERB_APP_KEY=local-key
REVERB_APP_SECRET=local-secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http
```

The matching `VITE_REVERB_APP_KEY`, `VITE_REVERB_HOST`, `VITE_REVERB_PORT` and `VITE_REVERB_SCHEME` are in the same file, because laravel-echo reads those in the browser. Change them only together, and run `npm run build` afterwards so the new values reach the bundle.

## Tests

```bash
php artisan test
```

The suite runs on in-memory SQLite with broadcasting disabled, so it never touches the database or the socket server from your `.env`.

## What it demonstrates

- WebSockets end to end: broadcasting events, authorizing private channels and reacting to them in a Livewire client.
- A working fallback when the socket is absent, so real time is an improvement rather than a requirement.
- Livewire 3 components with dependency-injected repositories.
- Group membership checks written as channel callbacks rather than controller code.
