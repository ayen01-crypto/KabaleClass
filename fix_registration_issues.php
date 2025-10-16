<?php
/**
 * Fix Registration Issues
 * This script will help diagnose and fix registration problems
 */

echo "KabaleClass Registration Fix Tool\n";
echo "=================================\n\n";

// Check PHP extensions
echo "1. Checking PHP Extensions:\n";
$required_extensions = ['pdo', 'pdo_mysql', 'mysqli'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "   ✓ $ext extension is loaded\n";
    } else {
        echo "   ✗ $ext extension is missing\n";
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    echo "\n❌ MISSING EXTENSIONS DETECTED!\n";
    echo "To fix this, you need to enable the following PHP extensions:\n";
    foreach ($missing_extensions as $ext) {
        echo "   - $ext\n";
    }
    echo "\nFor XAMPP users:\n";
    echo "1. Open php.ini file (usually in C:\\xampp\\php\\php.ini)\n";
    echo "2. Find and uncomment these lines (remove the semicolon):\n";
    echo "   extension=pdo_mysql\n";
    echo "   extension=mysqli\n";
    echo "3. Restart Apache in XAMPP Control Panel\n";
    echo "4. Run this script again\n\n";
    exit(1);
}

// Check database connection
echo "\n2. Testing Database Connection:\n";
try {
    $config = require 'config.php';
    $dbcfg = $config['db'];
    
    echo "   Host: {$dbcfg['host']}\n";
    echo "   Database: {$dbcfg['dbname']}\n";
    echo "   User: {$dbcfg['user']}\n";
    
    $dsn = "mysql:host={$dbcfg['host']};dbname={$dbcfg['dbname']};charset={$dbcfg['charset']}";
    $pdo = new PDO($dsn, $dbcfg['user'], $dbcfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "   ✓ Database connection successful\n";
    
} catch (PDOException $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
    echo "\n❌ DATABASE CONNECTION ISSUE!\n";
    echo "Please check:\n";
    echo "1. MySQL is running in XAMPP\n";
    echo "2. Database 'kabaleclass' exists\n";
    echo "3. Username and password are correct in config.php\n";
    echo "4. Run the initial setup: php seed.php\n\n";
    exit(1);
}

// Check if tables exist
echo "\n3. Checking Database Tables:\n";
$required_tables = ['users', 'courses', 'lectures', 'attendance', 'announcements', 'course_enrollments'];

foreach ($required_tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        echo "   ✓ $table table exists ($count records)\n";
    } catch (Exception $e) {
        echo "   ✗ $table table missing\n";
    }
}

// Check if courses have data
echo "\n4. Checking Courses Data:\n";
try {
    $stmt = $pdo->query('SELECT COUNT(*) FROM courses');
    $courseCount = $stmt->fetchColumn();
    
    if ($courseCount > 0) {
        echo "   ✓ Courses table has $courseCount courses\n";
        
        // Show sample courses
        $stmt = $pdo->query('SELECT course_code, course_name FROM courses ORDER BY course_code LIMIT 3');
        $sampleCourses = $stmt->fetchAll();
        echo "   Sample courses:\n";
        foreach ($sampleCourses as $course) {
            echo "     - {$course['course_code']}: {$course['course_name']}\n";
        }
    } else {
        echo "   ✗ Courses table is empty\n";
        echo "   Run: php run_comprehensive_migration.php\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error checking courses: " . $e->getMessage() . "\n";
}

// Check user table structure
echo "\n5. Checking User Table Structure:\n";
try {
    $stmt = $pdo->query('DESCRIBE users');
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $requiredColumns = ['course_id', 'year_of_study', 'coordinator_course_id', 'coordinator_year', 'faculty', 'department', 'course_unit', 'handling_year'];
    $missingColumns = [];
    
    foreach ($requiredColumns as $col) {
        if (in_array($col, $columns)) {
            echo "   ✓ $col column exists\n";
        } else {
            echo "   ✗ $col column missing\n";
            $missingColumns[] = $col;
        }
    }
    
    if (!empty($missingColumns)) {
        echo "\n   ❌ Missing columns detected!\n";
        echo "   Run: php run_comprehensive_migration.php\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error checking user table: " . $e->getMessage() . "\n";
}

echo "\n=================================\n";
echo "Registration Fix Tool Complete!\n";
echo "\nIf you see any ✗ errors above, follow the suggested fixes.\n";
echo "Most common issues:\n";
echo "1. Missing PHP extensions - Enable in php.ini\n";
echo "2. Database not running - Start MySQL in XAMPP\n";
echo "3. Missing tables/data - Run migrations\n";
echo "4. Wrong database config - Check config.php\n";
?>
