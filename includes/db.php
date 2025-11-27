<?php
$config = require __DIR__ . '/../config.php';
$dbcfg = $config['db'];

// Support both MySQL and SQLite
if (isset($dbcfg['type']) && $dbcfg['type'] === 'sqlite') {
    $dsn = "sqlite:" . __DIR__ . '/../' . $dbcfg['path'];
    try {
        $pdo = new PDO($dsn, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
} else {
    // MySQL connection
    $dsn = "mysql:host={$dbcfg['host']};dbname={$dbcfg['dbname']};charset={$dbcfg['charset']}";
    try {
        $pdo = new PDO($dsn, $dbcfg['user'], $dbcfg['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
}

function ensure_session() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function is_logged_in() {
    ensure_session();
    return !empty($_SESSION['user']);
}
