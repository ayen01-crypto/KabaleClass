<?php
// Add missing student and role-specific fields to users table

require __DIR__ . '/../includes/db.php';

try {
    $columns = $pdo->query("PRAGMA table_info(users)")->fetchAll();
    $column_names = array_column($columns, 'name');
    
    $migrations = [
        'course_id' => 'ALTER TABLE users ADD COLUMN course_id INTEGER',
        'programme_id' => 'ALTER TABLE users ADD COLUMN programme_id INTEGER',
        'year_of_study' => 'ALTER TABLE users ADD COLUMN year_of_study INTEGER',
        'coordinator_course_id' => 'ALTER TABLE users ADD COLUMN coordinator_course_id INTEGER',
        'coordinator_year' => 'ALTER TABLE users ADD COLUMN coordinator_year INTEGER',
        'faculty' => 'ALTER TABLE users ADD COLUMN faculty VARCHAR(255)',
        'department' => 'ALTER TABLE users ADD COLUMN department VARCHAR(255)',
        'course_unit' => 'ALTER TABLE users ADD COLUMN course_unit VARCHAR(255)',
        'handling_year' => 'ALTER TABLE users ADD COLUMN handling_year INTEGER',
    ];
    
    foreach ($migrations as $column => $sql) {
        if (!in_array($column, $column_names)) {
            $pdo->exec($sql);
            echo "✓ Added {$column} to users table\n";
        } else {
            echo "✗ Column {$column} already exists\n";
        }
    }
    
    echo "\n✅ Migration completed!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
