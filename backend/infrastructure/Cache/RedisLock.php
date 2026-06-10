<?php

declare(strict_types=1);

namespace Infrastructure\Cache;

use Hyperf\Di\Annotation\Inject;
use Hyperf\Redis\Redis;

class RedisLock
{
    #[Inject]
    protected Redis $redis;

    public function lock(string $key, int $ttl = 5): bool
    {
        $lockKey = 'lock:' . $key;
        $result = $this->redis->set($lockKey, (string) time(), ['NX', 'EX' => $ttl]);
        return (bool) $result;
    }

    public function unlock(string $key): bool
    {
        $lockKey = 'lock:' . $key;
        return (bool) $this->redis->del($lockKey);
    }
}
