<div class="max-w-3xl mx-auto mt-2 p-6 bg-white rounded-2xl shadow-md h-[500px] flex flex-col justify-between">
    <h1 class="text-2xl font-bold text-center text-gray-800">{{ $group->name }}</h1>
    <!-- Messages Box -->
    <div id="chat-box" class="messages overflow-y-auto space-y-3 p-4 bg-gray-50 rounded-lg flex-1">
        @if ($hasMore)
            <div class="text-center">
                <button type="button" wire:click="loadOlder" data-load-older
                    class="text-sm text-blue-600 hover:text-blue-800 underline">
                    Load older messages
                </button>
            </div>
        @endif

        @foreach ($chatMessages as $msg)
            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs">

                    <!-- Name -->
                    <div class="text-xs text-gray-500 mb-1 px-2">
                        {{ $msg->sender->name }}
                    </div>

                    <!-- Message -->
                    <div
                        class="px-3 py-2 rounded-2xl shadow-sm
            {{ $msg->sender_id === auth()->id()
                ? 'bg-blue-500 text-white rounded-br-md'
                : 'bg-gray-200 text-gray-800 rounded-bl-md' }}">

                        <!-- Message -->
                        <div class="text-sm leading-relaxed break-words">
                            {{ $msg->message }}
                        </div>

                        <!-- Time -->
                        <div
                            class="text-[10px] text-right mt-1
                {{ $msg->sender_id === auth()->id() ? 'text-blue-100' : 'text-gray-500' }}">
                            {{ $msg->created_at->diffForHumans() }}
                        </div>

                    </div>
                </div>
            </div>
        @endforeach

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="flex justify-start hidden">
            <div id="innerTypingIndicator"
                class="bg-gray-300 text-gray-700 text-sm px-3 py-1 rounded-full animate-pulse">

            </div>
        </div>
    </div>

    <!-- Message Input -->
    <form id="message-form" wire:submit.prevent="sendMessage" class="mt-4 flex items-center gap-2">
        <input id="message-input" type="text" wire:model="newMessage" wire:keydown.throttle.1000ms="typing"
            placeholder="اكتب رسالة..."
            class="flex-grow px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="submit" value="إرسال"
            class="bg-red-500 text-white px-5 py-2 rounded-xl hover:bg-blue-600 transition">
    </form>

    @error('newMessage')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <script>
        (function () {
            const myId = {{ auth()->id() }};
            const groupId = {{ $group->id }};

            window.chatWired = window.chatWired || {};

            window.groupChatScroll = window.groupChatScroll || function () {
                const box = document.getElementById('chat-box');
                if (box) {
                    box.scrollTop = box.scrollHeight;
                }
            };

            function showTyping(userName) {
                const indicator = document.getElementById('typing-indicator');
                const inner = document.getElementById('innerTypingIndicator');
                if (!indicator || !inner) {
                    return;
                }

                inner.innerText = userName + ' يكتب الآن...';
                indicator.classList.remove('hidden');

                clearTimeout(window.typingTimeout);
                window.typingTimeout = setTimeout(function () {
                    indicator.classList.add('hidden');
                    inner.innerText = '';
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
                        setTimeout(window.groupChatScroll, 100);
                    });
                }

                const key = 'group-' + groupId;

                if (!window.chatWired[key]) {
                    window.chatWired[key] = true;

                    window.Echo.private('group.' + groupId)
                        .listen('GroupMessageSent', function () {
                            Livewire.dispatch('messageReceived');
                        });

                    window.Echo.private('group.typing.' + groupId)
                        .listen('GroupTyping', function (e) {
                            if (Number(e.userId) !== myId) {
                                showTyping(e.userName);
                            }
                        });
                }

                window.groupChatScroll();
            }

            document.addEventListener('DOMContentLoaded', wire);
            document.addEventListener('livewire:navigated', wire);
        })();
    </script>
</div>
