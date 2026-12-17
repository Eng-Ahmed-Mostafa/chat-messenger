<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Who is typing in a conversation right now.
 *
 * The browser gets typing instantly over the WebSocket, but the WebSocket is
 * not always there (Reverb not started, port blocked, a page opened before the
 * socket connected). Keeping the state on the server means the same answer is
 * available on the next poll or page render, and it disappears on its own.
 */
class Typing
{
    /** How long one keystroke keeps a name visible. */
    public const TTL_SECONDS = 6;

    public static function directKey(int $userId, int $otherUserId): string
    {
        $ids = [$userId, $otherUserId];
        sort($ids);

        return 'typing:dm:'.$ids[0].':'.$ids[1];
    }

    public static function groupKey(int $groupId): string
    {
        return 'typing:group:'.$groupId;
    }

    public static function mark(string $key, int $userId, string $name): void
    {
        $entries = self::fresh($key);

        $entries[$userId] = ['name' => $name, 'at' => now()->getTimestamp()];

        Cache::put($key, $entries, now()->addSeconds(self::TTL_SECONDS * 2));
    }

    /**
     * Drop one person from the list: they sent the message, emptied the box or
     * stopped typing, so the label should go now rather than when the TTL runs out.
     */
    public static function forget(string $key, int $userId): void
    {
        $entries = self::fresh($key);

        unset($entries[$userId]);

        if ($entries === []) {
            Cache::forget($key);

            return;
        }

        Cache::put($key, $entries, now()->addSeconds(self::TTL_SECONDS * 2));
    }

    /**
     * Names of everyone else typing in the conversation, oldest first.
     *
     * @return string[]
     */
    public static function names(string $key, int $exceptUserId): array
    {
        $names = [];

        foreach (self::fresh($key) as $userId => $entry) {
            if ((int) $userId === $exceptUserId) {
                continue;
            }

            $names[] = $entry['name'];
        }

        return $names;
    }

    /**
     * "Sara is typing...", "Sara and Omar are typing...", "Sara, Omar and Ali are typing...".
     *
     * @param  string[]  $names
     */
    public static function label(array $names): string
    {
        if ($names === []) {
            return '';
        }

        if (count($names) === 1) {
            return $names[0].' is typing...';
        }

        if (count($names) === 2) {
            return $names[0].' and '.$names[1].' are typing...';
        }

        $last = array_pop($names);

        return implode(', ', $names).' and '.$last.' are typing...';
    }

    /**
     * @return array<int, array{name: string, at: int}>
     */
    private static function fresh(string $key): array
    {
        $now = now()->getTimestamp();
        $entries = Cache::get($key, []);

        return array_filter($entries, fn ($entry) => $now - $entry['at'] < self::TTL_SECONDS);
    }
}
