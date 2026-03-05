<?php

namespace App\Infrastructure\Dashboard\Cache;

final class InMemoryDashboardCache
{
    /**
     * @var array<string, mixed>
     */
    private array $cache = [];

    /**
     * @template T
     * @param callable():T $callback
     * @return T
     */
    public function get(string $key, callable $callback)
    {
        if (\array_key_exists($key, $this->cache)) {
            return $this->cache[$key];
        }

        $value = $callback();
        $this->cache[$key] = $value;

        return $value;
    }
}

