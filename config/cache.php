<?php

$host = $_ENV['REDIS_HOST'] ?? 'localhost';
$port = $_ENV['REDIS_PORT'] ?? '6379';
$database = $_ENV['REDIS_DB'] ?? 0;

return [
    'class' => yii\redis\Cache::class,
    'redis' => [
        'class' => yii\redis\Connection::class,
        'hostname' => $host,
        'port' => $port,
        'database' => $database,
    ],
];