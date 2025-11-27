<?php
// Email queue table for auto-responses and tracking

require __DIR__ . '/../includes/db.php';

try {
    // Create email_queue table if it doesn't exist
    $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='email_queue'");
    if (!$check->fetch()) {
        $pdo->exec("
            CREATE TABLE email_queue (
                queue_id INTEGER PRIMARY KEY AUTOINCREMENT,
                recipient_email VARCHAR(100) NOT NULL,
                subject VARCHAR(200) NOT NULL,
                body TEXT NOT NULL,
                email_type VARCHAR(50),
                event_id INTEGER,
                status VARCHAR(20) DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                sent_at TIMESTAMP NULL,
                error_message TEXT
            )
        ");
        echo "✓ Created email_queue table\n";
    }
    
    echo "✅ Email queue table ready!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
