<?php

return [
    'path' => base_path('modules'),

    'disabled' => array_filter(explode(',', env('MODULES_DISABLED', ''))),

    'cache' => [
        'enabled' => env('MODULE_CACHE_ENABLED', true),
        'key' => 'knowledge_hub_modular_cache',
        'lifetime' => 86400,
    ],

    'auto_register_routes' => true,
];
