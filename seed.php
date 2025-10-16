<?php
// Run this once to create the seed coordinator user
require __DIR__ . '/config.php';
require __DIR__ . '/includes/db.php';

$cfg = $config = require __DIR__ . '/config.php';
$seed = $cfg['seed_coordinator'];

$email = $seed['email'];
$name = $seed['name'];
$password = password_hash($seed['password'], PASSWORD_DEFAULT);

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Coordinator already exists: $email\n";
    exit;
}

$insert = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"coordinator")');
$insert->execute([$name,$email,$password]);
echo "Coordinator created: $email\n";
