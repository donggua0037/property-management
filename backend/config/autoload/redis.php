<?php

declare(strict_types=1);

return [
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'port' => (int) env('REDIS_PORT', '6379'),
        'auth' => env('REDIS_AUTH', ''),
        'database' => (int) env('REDIS_DB', '0'),
        'pool' => [
            'min_connections' => 1,
            'max_connections' => (int) env('REDIS_MAX_CONNECTIONS', '10'),
            'connect_timeout' => (float) env('REDIS_CONNECT_TIMEOUT', '10.0'),
            'wait_timeout' => (float) env('REDIS_WAIT_TIMEOUT', '3.0'),
            'heartbeat' => (int) env('REDIS_HEARTBEAT', '-1'),
            'max_idle_time' => (float) env('REDIS_MAX_IDLE_TIME', '60.0'),
        ],
    ],
];
