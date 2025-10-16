<?php
/**
 * Comprehensive Migration Runner
 * Run this script to apply all new features including courses and blog system
 */

require __DIR__ . '/includes/db.php';

echo "Starting comprehensive KabaleClass migration...\n";
echo "==============================================\n\n";

try {
    // Migration 1: Comprehensive Courses Update
    echo "1. Applying comprehensive courses update...\n";
    $migrationFile1 = __DIR__ . '/sql/migrations/20250115_comprehensive_courses_update.sql';
    
    if (!file_exists($migrationFile1)) {
        throw new Exception("Migration file not found: $migrationFile1");
    }
    
    $sql1 = file_get_contents($migrationFile1);
    $statements1 = array_filter(
        array_map('trim', explode(';', $sql1)),
        function($stmt) {
            return !empty($stmt) && !preg_match('/^--/', $stmt);
        }
    );
    
    $pdo->beginTransaction();
    
    foreach ($statements1 as $statement) {
        if (!empty(trim($statement))) {
            echo "   Executing: " . substr($statement, 0, 50) . "...\n";
            $pdo->exec($statement);
        }
    }
    
    $pdo->commit();
    echo "   ✓ Comprehensive courses update completed!\n\n";
    
    // Migration 2: Blog System
    echo "2. Applying blog system migration...\n";
    $migrationFile2 = __DIR__ . '/sql/migrations/20250115_blog_system.sql';
    
    if (!file_exists($migrationFile2)) {
        throw new Exception("Migration file not found: $migrationFile2");
    }
    
    $sql2 = file_get_contents($migrationFile2);
    $statements2 = array_filter(
        array_map('trim', explode(';', $sql2)),
        function($stmt) {
            return !empty($stmt) && !preg_match('/^--/', $stmt);
        }
    );
    
    $pdo->beginTransaction();
    
    foreach ($statements2 as $statement) {
        if (!empty(trim($statement))) {
            echo "   Executing: " . substr($statement, 0, 50) . "...\n";
            $pdo->exec($statement);
        }
    }
    
    $pdo->commit();
    echo "   ✓ Blog system migration completed!\n\n";
    
    // Create uploads directory
    echo "3. Creating upload directories...\n";
    $uploadDirs = [
        'uploads',
        'uploads/blog_images'
    ];
    
    foreach ($uploadDirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            echo "   ✓ Created directory: $dir\n";
        } else {
            echo "   ✓ Directory already exists: $dir\n";
        }
    }
    
    echo "\n==============================================\n";
    echo "🎉 COMPREHENSIVE MIGRATION COMPLETED SUCCESSFULLY!\n";
    echo "==============================================\n\n";
    
    echo "New features added:\n";
    echo "✓ Comprehensive course catalog with all Kabale University programs\n";
    echo "✓ Enhanced registration with faculty, department, and course unit fields\n";
    echo "✓ Updated year limits to maximum 5 years\n";
    echo "✓ Blog system with image upload capabilities\n";
    echo "✓ Blog categories and comment system\n";
    echo "✓ Enhanced lecturer registration with detailed information\n";
    echo "✓ Upload directories for blog images\n\n";
    
    echo "Available courses now include:\n";
    echo "- Faculty of Medicine and Health Sciences\n";
    echo "- Faculty of Agriculture and Environmental Sciences\n";
    echo "- Faculty of Engineering\n";
    echo "- Faculty of Computing, Library and Information Science\n";
    echo "- Faculty of Education\n";
    echo "- Faculty of Economics and Management Sciences\n";
    echo "- Faculty of Social Sciences\n";
    echo "- Faculty of Law\n";
    echo "- Faculty of Science\n";
    echo "- Postgraduate Programmes\n\n";
    
    echo "Blog system features:\n";
    echo "- Create and publish blog posts\n";
    echo "- Upload images with posts\n";
    echo "- Categorize posts\n";
    echo "- View and comment on posts\n";
    echo "- Pagination for better navigation\n\n";
    
    echo "Your KabaleClass application is now fully enhanced! 🎓✨\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
    echo "Please check your database configuration and try again.\n";
    exit(1);
}
?>
