<?php
return [
    'host' => getenv('DB_HOST') ?: 'db',
    'dbname' => getenv('DB_NAME') ?: 'asm_php2',
    'username' => getenv('DB_USER') ?: 'sunny',
    'password' => getenv('DB_PASS') ?: 'password',
    'charset' => 'utf8mb4'
];
