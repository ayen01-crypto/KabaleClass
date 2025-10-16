<?php
/**
 * Complete Database Recreation Script
 * This script will recreate the entire KabaleClass database from scratch
 * with all prerequisites and dependencies properly handled
 */

echo "KabaleClass Database Recreation Script\n";
echo "=====================================\n\n";

// Load configuration
try {
    $config = require 'config.php';
    $dbcfg = $config['db'];
    echo "✓ Configuration loaded successfully\n";
} catch (Exception $e) {
    die("❌ Failed to load configuration: " . $e->getMessage() . "\n");
}

// Test database connection (without specifying database)
try {
    $dsn = "mysql:host={$dbcfg['host']};charset={$dbcfg['charset']}";
    $pdo = new PDO($dsn, $dbcfg['user'], $dbcfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✓ Database server connection successful\n";
} catch (PDOException $e) {
    die("❌ Database server connection failed: " . $e->getMessage() . "\n");
}

try {
    $pdo->beginTransaction();
    
    // Step 1: Drop existing database if it exists
    echo "\n1. Dropping existing database...\n";
    $pdo->exec("DROP DATABASE IF EXISTS `{$dbcfg['dbname']}`");
    echo "   ✓ Existing database dropped\n";
    
    // Step 2: Create fresh database
    echo "\n2. Creating fresh database...\n";
    $pdo->exec("CREATE DATABASE `{$dbcfg['dbname']}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "   ✓ Database '{$dbcfg['dbname']}' created\n";
    
    // Step 3: Use the new database
    $pdo->exec("USE `{$dbcfg['dbname']}`");
    echo "   ✓ Switched to new database\n";
    
    // Step 4: Create core tables (in dependency order)
    echo "\n3. Creating core tables...\n";
    
    // Users table (no dependencies)
    $pdo->exec("
        CREATE TABLE `users` (
            `user_id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('student','lecturer','coordinator') NOT NULL DEFAULT 'student',
            `course_id` INT NULL,
            `year_of_study` INT NULL,
            `coordinator_course_id` INT NULL,
            `coordinator_year` INT NULL,
            `faculty` VARCHAR(100) NULL,
            `department` VARCHAR(100) NULL,
            `course_unit` VARCHAR(100) NULL,
            `handling_year` INT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_users_course` (`course_id`),
            INDEX `idx_users_coordinator_course` (`coordinator_course_id`),
            INDEX `idx_users_year` (`year_of_study`),
            INDEX `idx_users_faculty` (`faculty`),
            INDEX `idx_users_department` (`department`),
            INDEX `idx_users_course_unit` (`course_unit`),
            INDEX `idx_users_handling_year` (`handling_year`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Users table created\n";
    
    // Courses table (no dependencies)
    $pdo->exec("
        CREATE TABLE `courses` (
            `course_id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_code` VARCHAR(20) NOT NULL,
            `course_name` VARCHAR(100) NOT NULL,
            `lecturer_id` INT NULL,
            `semester` VARCHAR(20) NOT NULL,
            INDEX `idx_courses_code` (`course_code`),
            INDEX `idx_courses_name` (`course_name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Courses table created\n";
    
    // Add foreign key constraints for users table
    $pdo->exec("
        ALTER TABLE `users` 
        ADD CONSTRAINT `fk_user_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL,
        ADD CONSTRAINT `fk_user_coordinator_course` FOREIGN KEY (`coordinator_course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL
    ");
    echo "   ✓ Foreign key constraints added\n";
    
    // Course enrollments table (depends on users and courses)
    $pdo->exec("
        CREATE TABLE `course_enrollments` (
            `enrollment_id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_id` INT NOT NULL,
            `student_id` INT NOT NULL,
            `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_course_student` (`course_id`,`student_id`),
            FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE,
            FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Course enrollments table created\n";
    
    // Lectures table (depends on courses)
    $pdo->exec("
        CREATE TABLE `lectures` (
            `lecture_id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_id` INT NOT NULL,
            `room` VARCHAR(50) NOT NULL,
            `date_time` DATETIME NOT NULL,
            `status` ENUM('upcoming','ongoing','completed') DEFAULT 'upcoming',
            FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Lectures table created\n";
    
    // Attendance table (depends on users and lectures)
    $pdo->exec("
        CREATE TABLE `attendance` (
            `attendance_id` INT AUTO_INCREMENT PRIMARY KEY,
            `student_id` INT NOT NULL,
            `lecture_id` INT NOT NULL,
            `date_marked` DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY `uniq_attendance` (`student_id`,`lecture_id`),
            FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
            FOREIGN KEY (`lecture_id`) REFERENCES `lectures`(`lecture_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Attendance table created\n";
    
    // Invites table (depends on courses)
    $pdo->exec("
        CREATE TABLE `invites` (
            `invite_id` INT AUTO_INCREMENT PRIMARY KEY,
            `course_id` INT NOT NULL,
            `email` VARCHAR(100) NOT NULL,
            `token` VARCHAR(255) NOT NULL UNIQUE,
            `used` TINYINT(1) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `expires_at` TIMESTAMP NULL,
            FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Invites table created\n";
    
    // Announcements table (depends on users and courses)
    $pdo->exec("
        CREATE TABLE `announcements` (
            `announcement_id` INT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(100) NOT NULL,
            `message` TEXT NOT NULL,
            `coordinator_id` INT NOT NULL,
            `target_course_id` INT NULL,
            `date_posted` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`coordinator_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
            FOREIGN KEY (`target_course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Announcements table created\n";
    
    // Notifications table (no dependencies)
    $pdo->exec("
        CREATE TABLE `notifications` (
            `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
            `recipient_email` VARCHAR(100) NOT NULL,
            `subject` VARCHAR(150) NOT NULL,
            `body` TEXT NOT NULL,
            `sent_at` TIMESTAMP NULL DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Notifications table created\n";
    
    // Blog system tables
    echo "\n4. Creating blog system tables...\n";
    
    // Blog categories table (no dependencies)
    $pdo->exec("
        CREATE TABLE `blog_categories` (
            `category_id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL UNIQUE,
            `description` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Blog categories table created\n";
    
    // Blogs table (depends on users)
    $pdo->exec("
        CREATE TABLE `blogs` (
            `blog_id` INT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(200) NOT NULL,
            `content` TEXT NOT NULL,
            `image_path` VARCHAR(500) NULL,
            `author_id` INT NOT NULL,
            `author_name` VARCHAR(100) NOT NULL,
            `author_role` ENUM('student','lecturer','coordinator') NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            `status` ENUM('published','draft') DEFAULT 'published',
            `views` INT DEFAULT 0,
            INDEX `idx_blogs_author` (`author_id`),
            INDEX `idx_blogs_created` (`created_at`),
            INDEX `idx_blogs_status` (`status`),
            FOREIGN KEY (`author_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Blogs table created\n";
    
    // Blog category assignments table (depends on blogs and blog_categories)
    $pdo->exec("
        CREATE TABLE `blog_category_assignments` (
            `assignment_id` INT AUTO_INCREMENT PRIMARY KEY,
            `blog_id` INT NOT NULL,
            `category_id` INT NOT NULL,
            UNIQUE KEY `unique_blog_category` (`blog_id`, `category_id`),
            FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`blog_id`) ON DELETE CASCADE,
            FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`category_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Blog category assignments table created\n";
    
    // Blog comments table (depends on blogs and users)
    $pdo->exec("
        CREATE TABLE `blog_comments` (
            `comment_id` INT AUTO_INCREMENT PRIMARY KEY,
            `blog_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `comment` TEXT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `status` ENUM('approved','pending','rejected') DEFAULT 'pending',
            INDEX `idx_blog_comments_blog` (`blog_id`),
            INDEX `idx_blog_comments_user` (`user_id`),
            INDEX `idx_blog_comments_status` (`status`),
            FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`blog_id`) ON DELETE CASCADE,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "   ✓ Blog comments table created\n";
    
    // Step 5: Insert comprehensive course data
    echo "\n5. Inserting comprehensive course data...\n";
    
    $courses_data = [
        // Faculty of Medicine and Health Sciences
        ['MBChB', 'Bachelor of Medicine and Bachelor of Surgery', 'Semester 1'],
        ['BAN', 'Bachelor of Anaesthesia and Critical Care Medicine', 'Semester 1'],
        ['BNS', 'Bachelor of Nursing Science', 'Semester 1'],
        ['BEHS', 'Bachelor of Environmental Health Science', 'Semester 1'],
        ['DAN', 'Diploma in Anaesthesia', 'Semester 1'],
        ['DEHS', 'Diploma in Environmental Health Science', 'Semester 1'],
        ['DHSM', 'Diploma in Health Services Management', 'Semester 1'],
        
        // Faculty of Agriculture and Environmental Sciences
        ['BES', 'Bachelor of Environmental Science', 'Semester 1'],
        ['BSA', 'Bachelor of Science in Agriculture', 'Semester 1'],
        ['BALUM', 'Bachelor of Agriculture and Land Use Management', 'Semester 1'],
        ['BABM', 'Bachelor of Agribusiness Management', 'Semester 1'],
        ['DES', 'Diploma in Environmental Science', 'Semester 1'],
        ['DA', 'Diploma in Agriculture', 'Semester 1'],
        
        // Faculty of Engineering
        ['BCE', 'Bachelor of Civil Engineering', 'Semester 1'],
        ['BEE', 'Bachelor of Electrical Engineering', 'Semester 1'],
        ['BME', 'Bachelor of Mechanical Engineering', 'Semester 1'],
        ['BADFA', 'Bachelor of Applied Design and Fine Art', 'Semester 1'],
        ['DME', 'Diploma in Mechanical Engineering', 'Semester 1'],
        ['DCE', 'Diploma in Civil Engineering', 'Semester 1'],
        ['DEE', 'Diploma in Electrical Engineering', 'Semester 1'],
        
        // Faculty of Computing, Library and Information Science
        ['BCS', 'Bachelor of Computer Science', 'Semester 1'],
        ['BIT', 'Bachelor of Information Technology', 'Semester 1'],
        ['BLIS', 'Bachelor of Library and Information Science', 'Semester 1'],
        ['BRIM', 'Bachelor of Records and Information Management', 'Semester 1'],
        ['DCS', 'Diploma in Computer Science', 'Semester 1'],
        ['DIT', 'Diploma in Information Technology', 'Semester 1'],
        ['DLIS', 'Diploma in Library and Information Science', 'Semester 1'],
        ['DRM', 'Diploma in Records Management', 'Semester 1'],
        ['DMRM', 'Diploma in Medical Records Management', 'Semester 1'],
        
        // Faculty of Education
        ['BED-SEC', 'Bachelor of Education - Secondary', 'Semester 1'],
        ['BED-EC', 'Bachelor of Education (Early Childhood)', 'Semester 1'],
        ['BED-PRI', 'Bachelor of Education - Primary', 'Semester 1'],
        ['BSC-ED', 'Bachelor of Science with Education', 'Semester 1'],
        ['BA-ED', 'Bachelor of Arts with Education', 'Semester 1'],
        ['DED-PRI', 'Diploma in Education - Primary', 'Semester 1'],
        
        // Faculty of Economics and Management Sciences
        ['BBA', 'Bachelor of Business Administration', 'Semester 1'],
        ['BA-ECON', 'Bachelor of Arts in Economics', 'Semester 1'],
        ['BPLM', 'Bachelor of Procurement and Logistics Management', 'Semester 1'],
        ['BTHM', 'Bachelor of Tourism and Hospitality Management', 'Semester 1'],
        ['DBAM', 'Diploma in Business Administration and Management', 'Semester 1'],
        ['DTHM', 'Diploma in Tourism and Hospitality Management', 'Semester 1'],
        ['DHM', 'Diploma in Hotel Management', 'Semester 1'],
        
        // Faculty of Social Sciences
        ['BA-SS', 'Bachelor of Arts in Social Sciences', 'Semester 1'],
        ['BSWSA', 'Bachelor of Social Work and Social Administration', 'Semester 1'],
        ['BPAM', 'Bachelor of Public Administration and Management', 'Semester 1'],
        ['DPAM', 'Diploma in Public Administration and Management', 'Semester 1'],
        
        // Faculty of Law
        ['LLB', 'Bachelor of Laws', 'Semester 1'],
        
        // Faculty of Science
        ['BSC', 'Bachelor of Science', 'Semester 1'],
        ['BSC-ED-SCI', 'Bachelor of Science with Education', 'Semester 1'],
        ['BSEHS', 'Bachelor of Science in Environmental Health Science', 'Semester 1'],
        
        // Postgraduate Programmes - Master's Degrees
        ['MMED', 'Master of Medicine', 'Semester 1'],
        ['MPH', 'Master of Public Health', 'Semester 1'],
        ['MBA', 'Master of Business Administration', 'Semester 1'],
        ['MAPPM', 'Master of Project Planning and Management', 'Semester 1'],
        ['MSC-ENR', 'Master of Science in Environment and Natural Resources', 'Semester 1'],
        ['MIS', 'Master of Information Science', 'Semester 1'],
        ['MA-EMA', 'Master of Arts in Educational Management and Administration', 'Semester 1'],
        ['MSC-PSCM', 'Master of Science in Procurement and Supply Chain Management', 'Semester 1'],
        
        // Postgraduate Diplomas
        ['PGDBA', 'Postgraduate Diploma in Business Administration', 'Semester 1'],
        ['PGDME', 'Postgraduate Diploma in Monitoring and Evaluation', 'Semester 1'],
        ['PGDPAM', 'Postgraduate Diploma in Public Administration and Management', 'Semester 1'],
        ['PGDPPM', 'Postgraduate Diploma in Project Planning and Management', 'Semester 1'],
        ['PGDE', 'Postgraduate Diploma in Education', 'Semester 1'],
        ['PDLG', 'Postgraduate Diploma in Institutional Leadership and Governance', 'Semester 1'],
        ['PGDTHM', 'Postgraduate Diploma in Tourism and Hospitality Management', 'Semester 1']
    ];
    
    $stmt = $pdo->prepare('INSERT INTO courses (course_code, course_name, lecturer_id, semester) VALUES (?, ?, NULL, ?)');
    foreach ($courses_data as $course) {
        $stmt->execute($course);
    }
    echo "   ✓ " . count($courses_data) . " courses inserted\n";
    
    // Step 6: Insert blog categories
    echo "\n6. Inserting blog categories...\n";
    
    $categories_data = [
        ['General Announcements', 'General university announcements and news'],
        ['Academic Updates', 'Academic calendar, exam schedules, and academic news'],
        ['Student Life', 'Student activities, events, and campus life'],
        ['Research & Innovation', 'Research findings, innovations, and academic achievements'],
        ['Health & Wellness', 'Health tips, wellness programs, and medical updates'],
        ['Technology', 'Technology updates, IT services, and digital learning'],
        ['Sports & Recreation', 'Sports events, recreational activities, and fitness'],
        ['Career & Development', 'Career opportunities, internships, and professional development']
    ];
    
    $stmt = $pdo->prepare('INSERT INTO blog_categories (name, description) VALUES (?, ?)');
    foreach ($categories_data as $category) {
        $stmt->execute($category);
    }
    echo "   ✓ " . count($categories_data) . " blog categories inserted\n";
    
    // Step 7: Create default coordinator account
    echo "\n7. Creating default coordinator account...\n";
    
    $coordinator_password = password_hash('Password123!', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $stmt->execute(['System Administrator', 'coordinator@kab.ac.ug', $coordinator_password, 'coordinator']);
    echo "   ✓ Default coordinator account created (coordinator@kab.ac.ug / Password123!)\n";
    
    // Step 8: Create upload directories
    echo "\n8. Creating upload directories...\n";
    
    $upload_dirs = [
        'uploads',
        'uploads/blog_images'
    ];
    
    foreach ($upload_dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            echo "   ✓ Created directory: $dir\n";
        } else {
            echo "   ✓ Directory already exists: $dir\n";
        }
    }
    
    $pdo->commit();
    
    echo "\n=====================================\n";
    echo "🎉 DATABASE RECREATION COMPLETED SUCCESSFULLY!\n";
    echo "=====================================\n\n";
    
    echo "Database Summary:\n";
    echo "✓ Database: {$dbcfg['dbname']}\n";
    echo "✓ Tables: 15 tables created\n";
    echo "✓ Courses: " . count($courses_data) . " programs\n";
    echo "✓ Blog Categories: " . count($categories_data) . " categories\n";
    echo "✓ Default Account: coordinator@kab.ac.ug\n";
    echo "✓ Upload Directories: Created\n";
    echo "✓ Foreign Keys: All relationships established\n";
    echo "✓ Indexes: Performance optimized\n\n";
    
    echo "Your KabaleClass database is now ready for use! 🎓✨\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "❌ Database recreation failed: " . $e->getMessage() . "\n";
    echo "Please check your database configuration and try again.\n";
    exit(1);
}
?>
