<?php

namespace App\Support;

class Design
{
    public const DIRECTIONS = ['a', 'b', 'c'];

    public static function current(): string
    {
        $requested = request()->query('design');

        if ($requested && in_array($requested, self::DIRECTIONS, true)) {
            session(['design' => $requested]);
        }

        $direction = session('design', config('designs.default', 'a'));

        return in_array($direction, self::DIRECTIONS, true) ? $direction : 'a';
    }
}
