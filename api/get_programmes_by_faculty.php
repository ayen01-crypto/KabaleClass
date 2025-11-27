<?php
// API endpoint to get programmes - simplified version
require __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

try {
    // Return all programmes for now - programmes are stored in courses table
    $stmt = $pdo->query('SELECT course_id, course_code, course_name FROM courses ORDER BY course_code');
    $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($programmes);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
