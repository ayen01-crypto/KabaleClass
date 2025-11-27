<?php
// Add programme tracking to users table

require __DIR__ . '/../includes/db.php';

try {
    // Check if programme_id column exists
    $columns = $pdo->query("PRAGMA table_info(users)")->fetchAll();
    $has_programme = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'programme_id') {
            $has_programme = true;
            break;
        }
    }
    
    if (!$has_programme) {
        $pdo->exec("ALTER TABLE users ADD COLUMN programme_id INTEGER");
        echo "✓ Added programme_id to users table\n";
    }
    
    // Add target_programme_id to announcements
    $columns = $pdo->query("PRAGMA table_info(announcements)")->fetchAll();
    $has_target_prog = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'target_programme_id') {
            $has_target_prog = true;
            break;
        }
    }
    
    if (!$has_target_prog) {
        $pdo->exec("ALTER TABLE announcements ADD COLUMN target_programme_id INTEGER");
        echo "✓ Added target_programme_id to announcements table\n";
    }
    
    echo "✅ Database updated for programme-based communications!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
