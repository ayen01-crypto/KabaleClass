<?php
// Add blog tables for SQLite

require __DIR__ . '/../includes/db.php';

try {
    // Check if blogs table exists
    $pdo->query("SELECT 1 FROM blogs LIMIT 1");
} catch (Exception $e) {
    // Create blogs table
    $pdo->exec("
        CREATE TABLE blogs (
            blog_id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(200) NOT NULL,
            content TEXT NOT NULL,
            image_path VARCHAR(255),
            author_id INTEGER NOT NULL,
            author_name VARCHAR(100),
            author_role VARCHAR(50),
            status VARCHAR(20) DEFAULT 'published',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created blogs table\n";
}

try {
    // Check if blog_categories table exists
    $pdo->query("SELECT 1 FROM blog_categories LIMIT 1");
} catch (Exception $e) {
    // Create blog_categories table
    $pdo->exec("
        CREATE TABLE blog_categories (
            category_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(100) NOT NULL UNIQUE,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✓ Created blog_categories table\n";
}

try {
    // Check if blog_category_assignments table exists
    $pdo->query("SELECT 1 FROM blog_category_assignments LIMIT 1");
} catch (Exception $e) {
    // Create blog_category_assignments table
    $pdo->exec("
        CREATE TABLE blog_category_assignments (
            assignment_id INTEGER PRIMARY KEY AUTOINCREMENT,
            blog_id INTEGER NOT NULL,
            category_id INTEGER NOT NULL,
            UNIQUE(blog_id, category_id)
        )
    ");
    echo "✓ Created blog_category_assignments table\n";
}

echo "✅ Blog tables created successfully!\n";
