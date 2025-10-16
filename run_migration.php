<?php
/**
 * Database Migration Script
 * Run this script to apply the new course management features
 */

require __DIR__ . '/includes/db.php';

echo "Starting database migration...\n";

try {
    // Read the migration file
    $migrationFile = __DIR__ . '/sql/migrations/20250115_enhance_course_management.sql';
    
    if (!file_exists($migrationFile)) {
        throw new Exception("Migration file not found: $migrationFile");
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Split the SQL into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && !preg_match('/^--/', $stmt);
        }
    );
    
    $pdo->beginTransaction();
    
    foreach ($statements as $statement) {
        if (!empty(trim($statement))) {
            echo "Executing: " . substr($statement, 0, 50) . "...\n";
            $pdo->exec($statement);
        }
    }
    
    $pdo->commit();
    echo "Migration completed successfully!\n";
    echo "New features added:\n";
    echo "- Course and year fields for users\n";
    echo "- Comprehensive course catalog for Kabale University\n";
    echo "- Enhanced coordinator course management\n";
    echo "- Auto-enrollment for students\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>
