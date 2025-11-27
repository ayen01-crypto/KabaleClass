<?php
// API endpoint to get programmes for a selected faculty
require __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$faculty_id = (int)($_GET['faculty_id'] ?? 0);

if (!$faculty_id) {
    echo json_encode(['error' => 'Invalid faculty']);
    exit;
}

try {
    // Get all courses for the selected faculty
    // Courses in the courses table are the programmes/degrees
    $stmt = $pdo->prepare('SELECT course_id, course_code, course_name FROM courses WHERE faculty_id = ? ORDER BY course_code');
    $stmt->execute([$faculty_id]);
    $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($programmes);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
