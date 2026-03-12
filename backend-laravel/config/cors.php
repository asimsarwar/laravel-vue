<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_origins' => [
        'http://localhost:5173', // Vite (Vue 3 default)
        'http://localhost:8080', // Vue CLI
        'http://127.0.0.1:5173',
        'http://127.0.0.1:8080',
    ],

    'allowed_origins_patterns' => [],

    'allowed_methods' => ['*'], // Allows GET, POST, PUT, DELETE, OPTIONS

    'allowed_headers' => ['*'], // Allows Content-Type, Authorization, etc.

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true, // ✅ Critical for cookies/auth
];