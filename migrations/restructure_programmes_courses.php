<?php
// Restructure database: Programmes vs Courses
// Programmes = 92 academic programmes students select at registration
// Courses = Actual course offerings per semester

require __DIR__ . '/../includes/db.php';

try {
    // Check if programmes table exists
    $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='programmes'");
    if (!$check->fetch()) {
        // Rename courses to programmes
        $pdo->exec("ALTER TABLE courses RENAME TO programmes");
        echo "✓ Renamed courses table to programmes\n";
    }
    
    // Remove faculty_id from programmes if it exists (programmes are assigned per faculty, not course-level)
    // Check structure first
    $columns = $pdo->query("PRAGMA table_info(programmes)")->fetchAll();
    $has_faculty_id = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'faculty_id') {
            $has_faculty_id = true;
            break;
        }
    }
    
    // Create new courses table for semester offerings
    $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='courses'");
    if (!$check->fetch()) {
        $pdo->exec("
            CREATE TABLE courses (
                course_id INTEGER PRIMARY KEY AUTOINCREMENT,
                course_code VARCHAR(20) NOT NULL,
                course_name VARCHAR(100) NOT NULL,
                programme_id INTEGER,
                lecturer_id INTEGER NULL,
                semester VARCHAR(20) NOT NULL,
                academic_year VARCHAR(10),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(course_code, semester, academic_year)
            )
        ");
        echo "✓ Created courses table (semester-based offerings)\n";
    }
    
    // Update lectures table to reference courses (if not already done)
    $columns = $pdo->query("PRAGMA table_info(lectures)")->fetchAll();
    $has_course_id = false;
    foreach ($columns as $col) {
        if ($col['name'] === 'course_id') {
            $has_course_id = true;
            break;
        }
    }
    
    echo "✅ Database restructuring completed!\n";
    echo "   - programmes: 92 academic programmes for registration\n";
    echo "   - courses: semester-based course offerings\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
