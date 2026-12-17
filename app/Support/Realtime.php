<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class Realtime
{
    /**
     * Push an event to the WebSocket server without letting it decide whether
     * the request succeeds.
     *
     * The database write happens first. If Reverb is not running, or the port
     * is blocked, the message is still saved and the sender still sees it -
     * only the push to the other side is lost, and the client's fallback poll
     * picks it up.
     */
    public static function broadcast(object $event): void
    {
        try {
            broadcast($event);
        } catch (\Throwable $e) {
            Log::warning('Realtime broadcast failed; the change itself was saved.', [
                'event' => get_class($event),
                'error' => $e->getMessage(),
            ]);
        }
    }
}
