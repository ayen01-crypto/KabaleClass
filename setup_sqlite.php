<?php
// SQLite database setup for KabaleClass in Replit

$dbPath = __DIR__ . '/database.sqlite';

// Remove old database if exists
if (file_exists($dbPath)) {
    unlink($dbPath);
}

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating SQLite database...\n";
    
    // Create users table
    $pdo->exec("
        CREATE TABLE users (
            user_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role TEXT CHECK(role IN ('student','lecturer','coordinator')) NOT NULL DEFAULT 'student',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created users table\n";
    
    // Create courses table
    $pdo->exec("
        CREATE TABLE courses (
            course_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_code VARCHAR(20) NOT NULL,
            course_name VARCHAR(100) NOT NULL,
            lecturer_id INTEGER NULL,
            semester VARCHAR(20) NOT NULL
        )
    ");
    echo "✓ Created courses table\n";
    
    // Create lectures table
    $pdo->exec("
        CREATE TABLE lectures (
            lecture_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_id INTEGER NOT NULL,
            room VARCHAR(50) NOT NULL,
            date_time DATETIME NOT NULL,
            status TEXT CHECK(status IN ('upcoming','ongoing','completed')) DEFAULT 'upcoming'
        )
    ");
    echo "✓ Created lectures table\n";
    
    // Create attendance table
    $pdo->exec("
        CREATE TABLE attendance (
            attendance_id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL,
            lecture_id INTEGER NOT NULL,
            date_marked DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(student_id, lecture_id)
        )
    ");
    echo "✓ Created attendance table\n";
    
    // Create announcements table
    $pdo->exec("
        CREATE TABLE announcements (
            announcement_id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            coordinator_id INTEGER NOT NULL,
            target_course_id INTEGER NULL,
            date_posted TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created announcements table\n";
    
    // Create notifications table
    $pdo->exec("
        CREATE TABLE notifications (
            notification_id INTEGER PRIMARY KEY AUTOINCREMENT,
            recipient_email VARCHAR(100) NOT NULL,
            subject VARCHAR(150) NOT NULL,
            body TEXT NOT NULL,
            sent_at TIMESTAMP NULL DEFAULT NULL
        )
    ");
    echo "✓ Created notifications table\n";
    
    // Create course_enrollments table
    $pdo->exec("
        CREATE TABLE course_enrollments (
            enrollment_id INTEGER PRIMARY KEY AUTOINCREMENT,
            course_id INTEGER NOT NULL,
            student_id INTEGER NOT NULL,
            enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(course_id, student_id)
        )
    ");
    echo "✓ Created course_enrollments table\n";
    
    // Create invites table (from migrations)
    $pdo->exec("
        CREATE TABLE invites (
            invite_id INTEGER PRIMARY KEY AUTOINCREMENT,
            email VARCHAR(100) NOT NULL,
            role TEXT CHECK(role IN ('student','lecturer')) NOT NULL,
            token VARCHAR(64) NOT NULL UNIQUE,
            course_id INTEGER NULL,
            created_by INTEGER NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            expires_at TIMESTAMP NOT NULL,
            used INTEGER DEFAULT 0
        )
    ");
    echo "✓ Created invites table\n";
    
    // Create blog_posts table (from migrations)
    $pdo->exec("
        CREATE TABLE blog_posts (
            post_id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) NOT NULL UNIQUE,
            content TEXT NOT NULL,
            author_id INTEGER NOT NULL,
            published INTEGER DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created blog_posts table\n";
    
    echo "\n✅ SQLite database created successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
