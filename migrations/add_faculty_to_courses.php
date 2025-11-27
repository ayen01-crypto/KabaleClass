<?php
// Add faculty_id to courses table to link programmes to faculties

require __DIR__ . '/../includes/db.php';

try {
    // Check if faculty_id exists in courses table
    $columns = $pdo->query("PRAGMA table_info(courses)")->fetchAll();
    $has_faculty = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'faculty_id') {
            $has_faculty = true;
            break;
        }
    }
    
    if (!$has_faculty) {
        $pdo->exec("ALTER TABLE courses ADD COLUMN faculty_id INTEGER");
        echo "✓ Added faculty_id column to courses table\n";
        
        // Now link courses to faculties based on the seeding logic
        // This would need to be done manually based on how programmes were seeded
        echo "✓ Migration completed! Now populate faculty_id based on your faculty-course relationships.\n";
    } else {
        echo "✓ faculty_id column already exists\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
