import './bootstrap';

const POLL_INTERVAL = 4000;
const TYPING_TTL = 6500;
const TYPING_IDLE = 3000;

/**
 * The chat component puts its ids on #chat-root, so this file reads them from
 * the page that is on screen instead of capturing them when the script loads.
 * That keeps it correct after a wire:navigate jump between conversations.
 */
function currentChat() {
    const root = document.getElementById('chat-root');

    if (!root) {
        return null;
    }

    return {
        root,
        myId: Number(root.dataset.myId),
        isGroup: root.dataset.isGroup === 'true',
        groupId: root.dataset.groupId ? Number(root.dataset.groupId) : null,
        receiverId: root.dataset.receiverId ? Number(root.dataset.receiverId) : null,
    };
}

function scrollToLatest() {
    const box = document.getElementById('chat-box');

    if (box) {
        box.scrollTop = box.scrollHeight;
    }
}

/**
 * The typing indicator is rendered by the component, so a typing event only
 * asks for a fresh render. The extra timeout renders once more after the
 * server-side typing state has expired, which hides the text when someone
 * stops without sending anything.
 */
function typingChanged() {
    Livewire.dispatch('typingChanged');

    clearTimeout(window.chatTypingTimer);
    window.chatTypingTimer = setTimeout(function () {
        Livewire.dispatch('typingChanged');
    }, TYPING_TTL);
}

function hideTypingIndicator() {
    const wrap = document.getElementById('typing-indicator');
    const inner = document.getElementById('innerTypingIndicator');

    if (inner) {
        inner.textContent = '';
    }

    if (wrap) {
        wrap.classList.add('is-hidden');
    }
}

/**
 * Stop the typing state when it stops being true: the message went out, the box
 * was emptied, or nobody has typed for a few seconds. Without this the other
 * side keeps reading "is typing..." until the server TTL runs out, which is
 * what it looked like after a message had already arrived.
 */
function bindTyping() {
    const input = document.getElementById('message-input');

    if (!input || input.dataset.typingBound) {
        return;
    }

    input.dataset.typingBound = 'true';

    const stop = function () {
        clearTimeout(window.chatTypingIdle);
        hideTypingIndicator();

        if (!window.chatTypingSent) {
            return;
        }

        window.chatTypingSent = false;
        Livewire.dispatch('stoppedTyping');
    };

    input.addEventListener('input', function () {
        if (input.value.trim() === '') {
            stop();

            return;
        }

        window.chatTypingSent = true;

        clearTimeout(window.chatTypingIdle);
        window.chatTypingIdle = setTimeout(stop, TYPING_IDLE);
    });

    const form = input.closest('form');

    if (form && !form.dataset.typingBound) {
        form.dataset.typingBound = 'true';
        form.addEventListener('submit', stop);
    }
}

function startFallbackPolling() {
    if (window.chatPollTimer) {
        return;
    }

    window.chatPollTimer = setInterval(function () {
        if (document.hidden) {
            return;
        }

        Livewire.dispatch('messageReceived');
        Livewire.dispatch('typingChanged');
    }, POLL_INTERVAL);
}

function stopFallbackPolling() {
    clearInterval(window.chatPollTimer);
    window.chatPollTimer = null;
}

/**
 * Poll only while the WebSocket is down: Reverb not started, the port blocked,
 * a proxy dropping the upgrade. Without it a message written by someone else -
 * and the typing text - would only appear after a manual refresh.
 */
function watchRealtime() {
    if (window.chatRealtimeWatched) {
        return;
    }

    const pusher = window.Echo && window.Echo.connector && window.Echo.connector.pusher;
    const connection = pusher && pusher.connection;

    if (!connection) {
        startFallbackPolling();

        return;
    }

    window.chatRealtimeWatched = true;

    const sync = function () {
        const state = connection.state;

        if (state === 'connected') {
            stopFallbackPolling();
        } else if (state === 'unavailable' || state === 'failed' || state === 'disconnected') {
            startFallbackPolling();
        }
    };

    connection.bind('state_change', sync);
    sync();

    setTimeout(function () {
        if (connection.state !== 'connected') {
            startFallbackPolling();
        }
    }, 3000);
}

function subscribe(chat) {
    const channel = chat.isGroup
        ? 'group.' + chat.groupId
        : 'chat.' + chat.myId + '.' + chat.receiverId;

    const typingChannel = chat.isGroup
        ? 'group.typing.' + chat.groupId
        : 'typing.' + chat.receiverId + '.' + chat.myId;

    const messageEvent = chat.isGroup ? 'GroupMessageSent' : 'SentMessage';
    const typingEvent = chat.isGroup ? 'GroupTyping' : 'UserTyping';

    window.Echo.private(channel).listen(messageEvent, function () {
        Livewire.dispatch('messageReceived');
    });

    window.Echo.private(typingChannel).listen(typingEvent, function () {
        typingChanged();
    });
}

/**
 * Follow new messages at the bottom of the thread, the way the sender's own
 * page does, unless the reader scrolled up to read history.
 */
function watchThreadGrowth() {
    const box = document.getElementById('chat-box');

    if (!box || box.dataset.growthWatched) {
        return;
    }

    box.dataset.growthWatched = 'true';

    new MutationObserver(function () {
        const nearBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 160;

        if (nearBottom) {
            scrollToLatest();
        }
    }).observe(box, { childList: true, subtree: true });
}

/**
 * The sidebar is its own component and polls on its own, so it stays current
 * without a socket. With a socket we can do better and refresh it the moment a
 * group is created or someone is added, on any page of the app.
 */
function wireSidebar() {
    const userId = document.body.dataset.userId;

    if (!userId || !window.Echo || window.chatListSubscribed) {
        return;
    }

    window.chatListSubscribed = true;

    window.Echo.private('user.' + userId).listen('ConversationListChanged', function () {
        Livewire.dispatch('conversationsChanged');
    });
}

function wire() {
    const chat = currentChat();

    if (!chat) {
        return;
    }

    if (!window.chatScrollBound) {
        window.chatScrollBound = true;

        Livewire.on('scrollToLatest', function () {
            setTimeout(scrollToLatest, 60);
        });
    }

    if (window.Echo) {
        const key = (chat.isGroup ? 'group-' : 'chat-') + (chat.isGroup ? chat.groupId : chat.myId + '-' + chat.receiverId);

        window.chatSubscribed = window.chatSubscribed || {};

        if (!window.chatSubscribed[key]) {
            window.chatSubscribed[key] = true;
            subscribe(chat);
        }
    }

    bindTyping();
    watchRealtime();
    watchThreadGrowth();
    scrollToLatest();
}

// Keep the reader's place when older messages are prepended.
document.addEventListener('click', function (event) {
    if (!event.target.closest('[data-load-older]')) {
        return;
    }

    const box = document.getElementById('chat-box');

    if (!box) {
        return;
    }

    const height = box.scrollHeight;
    const top = box.scrollTop;
    let tries = 0;

    const keep = setInterval(function () {
        const current = document.getElementById('chat-box');

        if (!current || ++tries > 20) {
            clearInterval(keep);

            return;
        }

        if (current.scrollHeight !== height) {
            current.scrollTop = current.scrollHeight - height + top;
            clearInterval(keep);
        }
    }, 50);
});

document.addEventListener('DOMContentLoaded', function () {
    wireSidebar();
    wire();
});

document.addEventListener('livewire:navigated', function () {
    wireSidebar();
    wire();
});
