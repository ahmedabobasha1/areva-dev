<?php

namespace App\Models\Concerns;

trait HasSingleton
{
    public static function current(): static
    {
        return static::query()->firstOrCreate([]);
    }
}
