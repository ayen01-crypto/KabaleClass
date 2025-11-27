<?php
// Auto-send announcement notifications to affected users

require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/EmailService.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $config = require __DIR__ . '/../config.php';
    $emailService = new EmailService($pdo, $config);
    
    // Get announcement ID from request
    $announcement_id = $_POST['announcement_id'] ?? null;
    
    if (!$announcement_id) {
        throw new Exception('Announcement ID required');
    }
    
    // Get announcement details
    $stmt = $pdo->prepare('SELECT a.*, u.name as lecturer_name FROM announcements a JOIN users u ON a.coordinator_id = u.user_id WHERE a.announcement_id = ?');
    $stmt->execute([$announcement_id]);
    $announcement = $stmt->fetch();
    
    if (!$announcement) {
        throw new Exception('Announcement not found');
    }
    
    // Get recipients based on programme
    $recipients = [];
    if ($announcement['target_programme_id']) {
        // Send to students in this programme
        $stmt = $pdo->prepare('SELECT DISTINCT u.email, u.name FROM users u WHERE u.role = "student" AND u.programme_id = ?');
        $stmt->execute([$announcement['target_programme_id']]);
        $recipients = $stmt->fetchAll();
    } else {
        // Send to all students
        $stmt = $pdo->query('SELECT email, name FROM users WHERE role = "student"');
        $recipients = $stmt->fetchAll();
    }
    
    // Send emails
    $sent_count = 0;
    foreach ($recipients as $recipient) {
        if ($emailService->sendAnnouncementEmail(
            $recipient['email'],
            $announcement['title'],
            $announcement['message'],
            $announcement['lecturer_name']
        )) {
            $sent_count++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => "Announcement sent to $sent_count recipients",
        'count' => $sent_count
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
