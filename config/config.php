<?php

require_once 'loadenv.php';

loadEnv(__DIR__ . '/../.env');

return [
    'database' => [
        'host' => getenv('DB_HOST'),
        'port' => getenv('DB_PORT') ?? 3306,
        'database' => getenv('DB_DATABASE'),
        'username' => getenv('DB_USERNAME'),
        'password' => getenv('DB_PASSWORD'),
        'charset' => 'utf8mb4'
    ],
    'jwt' => [
        'secret' => getenv('JWT_SECRET'),
        'algorithm' => 'HS256',
        'expiration' => 3600
    ],
    'encryption' => [
        'key' => getenv('ENCRYPTION_KEY')
    ],
    'api' => [
        'secret_key' => getenv('API_SECRET_KEY'),
        'base_url' => 'http://localhost:8000/api',
        'version' => 'v1'
    ],
    'rate_limit' => [
        'enabled' => true,
        'requests_per_minute' => 60,
        'storage' => 'file'
    ],
    'cors' => [
        'origins' => [
    '*',
],
        'methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'headers' => ['Content-Type', 'Authorization', 'X-API-Key']
    ],
    'endpoints' => [
        'users' => [
            'table' => 'users',
            'columns' => [
                [
                    'name' => 'Name',
                    'type' => 'VARCHAR(255)',
                    'required' => false,
                    'unique' => false,
                ],
                [
                    'name' => 'Age',
                    'type' => 'VARCHAR(255)',
                    'required' => false,
                    'unique' => false,
                ],
                [
                    'name' => 'Password',
                    'type' => 'VARCHAR(255)',
                    'required' => false,
                    'unique' => false,
                ],
            ],
            'created_at' => '2025-10-25 16:05:23',
            'controller' => 'UsersController',
        ],
    ]
];