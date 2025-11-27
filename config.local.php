<?php
// Replit configuration for KabaleClass
return [
    'db' => [
        'type' => 'sqlite',
        'path' => 'database.sqlite',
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
