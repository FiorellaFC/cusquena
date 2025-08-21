<?php
// app/config/config.php
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME') ?: 'la_cusquena',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'base_url' => rtrim(getenv('BASE_URL') ?: '', '/'),
        'jwt_secret' => getenv('JWT_SECRET') ?: 'change_me_secret'
    ]
];
