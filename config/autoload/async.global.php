<?php

declare(strict_types=1);

return [
    'webware-async' => [
        'http-server' => [
            'host'                   => getenv('WEBWARE_ASYNC_HOST') ?: '0.0.0.0',
            'port'                   => (int) (getenv('WEBWARE_ASYNC_PORT') ?: 8080),
            'workers'                => getenv('WEBWARE_ASYNC_WORKERS') ?: 'auto',
            'scheme'                 => 'http',
            'debug'                  => '1' === getenv('WEBWARE_ASYNC_DEBUG'),
            'keep_alive_timeout'     => 30,
            'shutdown_timeout'       => 10,
            'max_body_size'          => 10_485_760,
            'backpressure_target_ms' => 20,
            'hot_reload'             => [
                'enabled'     => '1' === getenv('WEBWARE_ASYNC_HOT_RELOAD'),
                'paths'       => ['src', 'config'],
                'extensions'  => ['php'],
                'debounce_ms' => 300,
                'max_hold_ms' => 2_000,
            ],
            'static'                 => [
                [
                    'prefix' => '/assets/',
                    'root'   => 'public/assets',
                ],
            ],
        ],
    ],
];
