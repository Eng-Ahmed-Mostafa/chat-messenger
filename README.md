# Chat app

A real-time chat application built with Laravel 11, Livewire 3 and Laravel Reverb. One-to-one conversations and group chats, with typing indicators, online/offline presence, and messages pushed over WebSockets instead of polling.

## Features

- **One-to-one chat** - pick a user from the user list, open a private conversation, and send messages that are stored and broadcast to the other side.
- **Group chat** - create a group, choose its members, and chat in a shared channel; channel authorization checks that the user actually belongs to the group.
- **Typing indicators** - a typing event is broadcast to the other participant, or to the whole group.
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
- **Events** - `SentMessage` and `UserTyping` for direct chats, `GroupMessageSent` and `GroupTyping` for groups. The Livewire components listen for `messageReceived` and append the new message without a page reload.
- **Channels** - `chat.{senderId}.{receiverId}`, `typing.{typerId}.{receiverId}`, `group.{groupId}` and `group.typing.{groupId}`.

## Running locally

```bash
git clone https://github.com/Eng-Ahmed-Mostafa/chat_app.git
cd chat_app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

Then start the WebSocket server and the asset watcher in two more terminals:

```bash
php artisan reverb:start
npm run dev
```

If the WebSocket server is not reachable, the app does not break: a send is still stored and still shows for the sender, and the chat page polls every few seconds so messages and typing text keep arriving instead of waiting for a manual refresh.

For broadcasting, set `BROADCAST_CONNECTION=reverb` plus `REVERB_APP_ID`, `REVERB_APP_KEY`, `REVERB_APP_SECRET`, `REVERB_HOST`, `REVERB_PORT` and `REVERB_SCHEME` in `.env`, along with the matching `VITE_REVERB_*` values that laravel-echo reads in the browser. Register two users in two browsers to see messages and typing indicators travel live.

## What it demonstrates

- WebSockets end to end: broadcasting events, authorizing private channels and reacting to them in a Livewire client.
- Livewire 3 components with dependency-injected repositories.
- Group membership checks written as channel callbacks rather than controller code.
