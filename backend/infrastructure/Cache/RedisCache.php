<?php

declare(strict_types=1);

namespace Infrastructure\Cache;

use Hyperf\Redis\Redis;
use Hyperf\Di\Annotation\Inject;

class RedisCache
{
    #[Inject]
    protected Redis $redis;

    public function get(string $key): ?string
    {
        $value = $this->redis->get($key);
        return is_string($value) ? $value : null;
    }

    public function set(string $key, string $value, int $ttl = 3600): bool
    {
        return (bool) $this->redis->setex($key, $ttl, $value);
    }

    public function delete(string $key): bool
    {
        return (bool) $this->redis->del($key);
    }

    public function exists(string $key): bool
    {
        return (bool) $this->redis->exists($key);
    }

    public function increment(string $key, int $amount = 1): int
    {
        return (int) $this->redis->incrBy($key, $amount);
    }

    public function getJson(string $key): ?array
    {
        $value = $this->get($key);
        if ($value === null) {
            return null;
        }
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : null;
    }

    public function setJson(string $key, array $value, int $ttl = 3600): bool
    {
        return $this->set($key, json_encode($value, JSON_UNESCAPED_UNICODE), $ttl);
    }

    public function acquireLock(string $key, int $ttl = 10): bool
    {
        return (bool) $this->redis->set($key, '1', ['NX', 'EX' => $ttl]);
    }

    public function releaseLock(string $key): bool
    {
        return (bool) $this->redis->del($key);
    }

    public function hSet(string $key, string $field, string $value): bool
    {
        return (bool) $this->redis->hSet($key, $field, $value);
    }

    public function hGet(string $key, string $field): ?string
    {
        $value = $this->redis->hGet($key, $field);
        return is_string($value) ? $value : null;
    }

    public function hGetAll(string $key): array
    {
        return $this->redis->hGetAll($key);
    }

    public function hDel(string $key, string $field): bool
    {
        return (bool) $this->redis->hDel($key, $field);
    }

    public function hExists(string $key, string $field): bool
    {
        return (bool) $this->redis->hExists($key, $field);
    }
}
