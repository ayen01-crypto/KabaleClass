<?php
/**
 * Quick Diagnostic Script
 * Identifies the exact issue preventing database setup
 */

echo "KabaleClass Quick Diagnostic\n";
echo "===========================\n\n";

// Check 1: PHP Version
echo "1. PHP Version: " . PHP_VERSION . "\n";

// Check 2: Required Extensions
echo "\n2. PHP Extensions:\n";
$required_extensions = ['pdo', 'pdo_mysql', 'mysqli'];
$all_good = true;

foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "   ✓ $ext - LOADED\n";
    } else {
        echo "   ✗ $ext - MISSING\n";
        $all_good = false;
    }
}

if (!$all_good) {
    echo "\n❌ MISSING EXTENSIONS DETECTED!\n";
    echo "Fix: Enable extensions in php.ini and restart Apache\n";
    exit(1);
}

// Check 3: Configuration
echo "\n3. Configuration:\n";
try {
    $config = require 'config.php';
    $dbcfg = $config['db'];
    echo "   ✓ Config loaded\n";
    echo "   Host: {$dbcfg['host']}\n";
    echo "   Database: {$dbcfg['dbname']}\n";
    echo "   User: {$dbcfg['user']}\n";
} catch (Exception $e) {
    echo "   ✗ Config error: " . $e->getMessage() . "\n";
    exit(1);
}

// Check 4: Database Connection
echo "\n4. Database Connection:\n";
try {
    $dsn = "mysql:host={$dbcfg['host']};charset={$dbcfg['charset']}";
    $pdo = new PDO($dsn, $dbcfg['user'], $dbcfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "   ✓ MySQL server connection successful\n";
} catch (PDOException $e) {
    echo "   ✗ MySQL connection failed: " . $e->getMessage() . "\n";
    echo "\nPossible solutions:\n";
    echo "- Start MySQL in XAMPP Control Panel\n";
    echo "- Check username/password in config.php\n";
    echo "- Verify MySQL is running on port 3306\n";
    exit(1);
}

// Check 5: Database Exists
echo "\n5. Database Check:\n";
try {
    $pdo->exec("USE `{$dbcfg['dbname']}`");
    echo "   ✓ Database '{$dbcfg['dbname']}' exists and accessible\n";
} catch (PDOException $e) {
    echo "   ✗ Database '{$dbcfg['dbname']}' not accessible: " . $e->getMessage() . "\n";
    echo "\nSolution: Create database or run recreation script\n";
    exit(1);
}

// Check 6: Tables Exist
echo "\n6. Tables Check:\n";
$tables = ['users', 'courses', 'blog_categories'];
$missing_tables = [];

foreach ($tables as $table) {
    try {
        $pdo->query("SELECT 1 FROM $table LIMIT 1");
        echo "   ✓ $table table exists\n";
    } catch (Exception $e) {
        echo "   ✗ $table table missing\n";
        $missing_tables[] = $table;
    }
}

if (!empty($missing_tables)) {
    echo "\n❌ MISSING TABLES DETECTED!\n";
    echo "Missing: " . implode(', ', $missing_tables) . "\n";
    echo "\nSolution: Run database recreation script\n";
    echo "Command: php recreate_database.php\n";
    exit(1);
}

echo "\n===========================\n";
echo "🎉 ALL CHECKS PASSED!\n";
echo "===========================\n\n";
echo "Your database is ready for use!\n";
echo "You can now:\n";
echo "- Use the registration system\n";
echo "- Access the blog system\n";
echo "- Manage courses and users\n";
echo "- All features should work perfectly\n";
?>
