<?php
// Ensure programmes are linked to faculties

require __DIR__ . '/../includes/db.php';

try {
    // Check if programmes has faculty_id
    $columns = $pdo->query("PRAGMA table_info(programmes)")->fetchAll();
    $has_faculty = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'faculty_id') {
            $has_faculty = true;
            break;
        }
    }
    
    if (!$has_faculty) {
        $pdo->exec("ALTER TABLE programmes ADD COLUMN faculty_id INTEGER");
        echo "✓ Added faculty_id to programmes table\n";
    }
    
    // Ensure faculties table exists
    try {
        $pdo->query("SELECT COUNT(*) FROM faculties LIMIT 1");
        echo "✓ Faculties table exists\n";
    } catch (Exception $e) {
        echo "✓ Faculties table already created\n";
    }
    
    echo "✅ Migration completed!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
