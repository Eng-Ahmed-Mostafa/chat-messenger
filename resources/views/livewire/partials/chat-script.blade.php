<script>
    (function () {
        const myId = {{ auth()->id() }};
        const isGroup = {{ $isGroup ? 'true' : 'false' }};
        const groupId = {{ $isGroup ? (int) $groupId : 'null' }};
        const receiverId = {{ $isGroup ? 'null' : (int) $receiverId }};

        window.chatWired = window.chatWired || {};

        window.chatScroll = window.chatScroll || function () {
            const box = document.getElementById('chat-box');
            if (box) {
                box.scrollTop = box.scrollHeight;
            }
        };

        function showTyping(label) {
            const indicator = document.getElementById('typing-indicator');
            const inner = document.getElementById('innerTypingIndicator');
            if (!indicator) {
                return;
            }
            if (inner && label) {
                inner.innerText = label;
            }
            indicator.classList.remove('is-hidden', 'hidden');
            clearTimeout(window.typingTimeout);
            window.typingTimeout = setTimeout(function () {
                indicator.classList.add('is-hidden', 'hidden');
            }, 5000);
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

        function wire() {
            if (!window.chatWired.scrollBound) {
                window.chatWired.scrollBound = true;
                Livewire.on('messageReceived', function () {
                    setTimeout(window.chatScroll, 100);
                });
                Livewire.on('scrollToLatest', function () {
                    setTimeout(window.chatScroll, 60);
                });
            }

            const key = (isGroup ? 'group-' : 'chat-') + (isGroup ? groupId : myId + '-' + receiverId);

            if (!window.chatWired[key]) {
                window.chatWired[key] = true;

                if (isGroup) {
                    window.Echo.private('group.' + groupId)
                        .listen('GroupMessageSent', function () {
                            Livewire.dispatch('messageReceived');
                        });

                    window.Echo.private('group.typing.' + groupId)
                        .listen('GroupTyping', function (e) {
                            if (Number(e.userId) !== myId) {
                                showTyping(e.userName + ' يكتب الآن...');
                            }
                        });
                } else {
                    window.Echo.private('chat.' + myId + '.' + receiverId)
                        .listen('SentMessage', function () {
                            Livewire.dispatch('messageReceived');
                        });

                    window.Echo.private('typing.' + receiverId + '.' + myId)
                        .listen('UserTyping', function () {
                            showTyping(null);
                        });
                }
            }

            window.chatScroll();
        }

        document.addEventListener('DOMContentLoaded', wire);
        document.addEventListener('livewire:navigated', wire);
    })();
</script>
