<?php
require __DIR__ . '/../includes/db.php';
ensure_session();

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

$user = $_SESSION['user'];
$uploadDir = __DIR__ . '/../uploads/profile_pictures/';

// Create directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Validate file upload
if (!isset($_FILES['profile_picture'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file = $_FILES['profile_picture'];
$maxSize = 5 * 1024 * 1024; // 5MB
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

// Validate file size
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['error' => 'File size must be less than 5MB']);
    exit;
}

// Validate file type
if (!in_array($file['type'], $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed']);
    exit;
}

// Generate unique filename
$fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileName = 'profile_' . $user['id'] . '_' . time() . '.' . $fileExt;
$filePath = $uploadDir . $fileName;

// Move uploaded file
if (!move_uploaded_file($file['tmp_name'], $filePath)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to upload file']);
    exit;
}

// Delete old profile picture if exists
try {
    $stmt = $pdo->prepare('SELECT profile_picture FROM users WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $oldPicture = $stmt->fetch()['profile_picture'];
    
    if ($oldPicture && file_exists($uploadDir . $oldPicture)) {
        unlink($uploadDir . $oldPicture);
    }
} catch (Exception $e) {
    error_log('Error deleting old profile picture: ' . $e->getMessage());
}

// Update database
try {
    $stmt = $pdo->prepare('UPDATE users SET profile_picture = ? WHERE user_id = ?');
    $stmt->execute([$fileName, $user['id']]);
    
    // Update session
    $_SESSION['user']['profile_picture'] = $fileName;
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Profile picture updated successfully',
        'picture' => $fileName
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
