<?php
// Add faculties table and migrate courses

require __DIR__ . '/../includes/db.php';

try {
    // Create faculties table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS faculties (
            faculty_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(200) NOT NULL UNIQUE,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created faculties table\n";
    
    // Add faculty_id column to courses table if it doesn't exist
    $pdo->exec("
        PRAGMA table_info(courses);
    ");
    $columns = $pdo->query("PRAGMA table_info(courses)")->fetchAll();
    $hasFactulyId = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'faculty_id') {
            $hasFactulyId = true;
            break;
        }
    }
    
    if (!$hasFactulyId) {
        $pdo->exec("ALTER TABLE courses ADD COLUMN faculty_id INTEGER");
        echo "✓ Added faculty_id column to courses table\n";
    }
    
    echo "✅ Migration completed!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
