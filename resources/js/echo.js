import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

/**
 * The broadcast settings are rendered into the page by the Blade layout
 * (window.chatBroadcast), so the same built assets work against Reverb in
 * development and Pusher in production without a rebuild.
 */
const runtime = window.chatBroadcast || {};

const options = runtime.broadcaster === 'reverb'
    ? {
        broadcaster: 'reverb',
        key: runtime.key ?? import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: runtime.wsHost ?? import.meta.env.VITE_REVERB_HOST,
        wsPort: runtime.wsPort ?? import.meta.env.VITE_REVERB_PORT ?? 80,
        wssPort: runtime.wssPort ?? import.meta.env.VITE_REVERB_PORT ?? 443,
        forceTLS: runtime.forceTLS ?? (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
    }
    : {
        broadcaster: 'pusher',
        key: runtime.key ?? import.meta.env.VITE_PUSHER_APP_KEY,
        cluster: runtime.cluster ?? import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
        forceTLS: true,
        enabledTransports: ['ws', 'wss'],
    };

window.Echo = new Echo(options);
