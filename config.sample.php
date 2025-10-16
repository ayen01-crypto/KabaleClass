<?php
// Copy this file to config.php and update values
return [
    'db' => [
        'host' => '127.0.0.1',
        'dbname' => 'kabaleclass',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'smtp' => [
        'host' => 'smtp.example.com',
        'port' => 587,
        'username' => 'your@kab.ac.ug',
        'password' => 'smtp-password',
        'secure' => 'tls'
    ],
    'seed_coordinator' => [
        'name' => 'System Administrator',
        'email' => 'coordinator@kab.ac.ug',
        'password' => 'Password123!'
    ]
];
