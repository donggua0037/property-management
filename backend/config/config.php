<?php

declare(strict_types=1);

return [
    'app_name' => env('APP_NAME', 'property-management'),
    'timezone' => 'Asia/Shanghai',
    'scan' => [
        'paths' => [
            BASE_PATH . '/app',
            BASE_PATH . '/infrastructure',
        ],
        'ignore_annotations' => [
            'mixin',
        ],
    ],
];
