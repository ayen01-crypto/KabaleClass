<?php
require __DIR__ . '/../includes/db.php';
ensure_session();

if (!is_logged_in() || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$user = $_SESSION['user'];
$programme_id = $user['course_id'] ?? null;

// Get all courses offered for this programme
$courses = [];
if ($programme_id) {
    try {
        $stmt = $pdo->prepare('SELECT c.* FROM courses c 
                              JOIN course_enrollments ce ON c.course_id = ce.course_id 
                              WHERE c.course_id = ? 
                              GROUP BY c.course_id');
        $stmt->execute([$programme_id]);
        $courses = $stmt->fetchAll();
    } catch (Exception $e) {
        $courses = [];
    }
}

// Get enrolled courses for this student
$enrolled_courses = [];
try {
    $stmt = $pdo->prepare('SELECT c.* FROM courses c 
                          JOIN course_enrollments ce ON c.course_id = ce.course_id 
                          WHERE ce.student_id = ? 
                          ORDER BY c.course_code');
    $stmt->execute([$user['id']]);
    $enrolled_courses = $stmt->fetchAll();
} catch (Exception $e) {
    $enrolled_courses = [];
}

require __DIR__ . '/../includes/header.php';
?>

<main>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">📚 Available Courses</h1>
            <p class="dashboard-subtitle">Browse and view courses offered in your programme</p>
        </div>
        
        <?php if (empty($courses)): ?>
            <div class="alert alert-info">
                <p>No courses are currently offered in your programme. Please check back later.</p>
            </div>
        <?php else: ?>
            <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                <?php foreach ($courses as $course): ?>
                    <div class="dynamic-card" style="padding: 1.5rem;">
                        <h3 style="margin-top: 0; color: var(--primary-color);">
                            <?php echo htmlspecialchars($course['course_code']); ?>
                        </h3>
                        <p style="font-weight: bold; margin: 0.5rem 0;">
                            <?php echo htmlspecialchars($course['course_name']); ?>
                        </p>
                        
                        <?php if (!empty($course['course_description'])): ?>
                            <p style="color: var(--text-secondary); margin: 1rem 0; font-size: 0.9rem;">
                                <?php echo htmlspecialchars($course['course_description']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-light);">
                            <?php 
                            $is_enrolled = false;
                            foreach ($enrolled_courses as $enrolled) {
                                if ($enrolled['course_id'] == $course['course_id']) {
                                    $is_enrolled = true;
                                    break;
                                }
                            }
                            ?>
                            
                            <?php if ($is_enrolled): ?>
                                <span style="background: #dcfce7; color: #16a34a; padding: 0.5rem 1rem; border-radius: 0.25rem; display: inline-block; font-weight: bold;">
                                    ✓ Enrolled
                                </span>
                            <?php else: ?>
                                <span style="background: #dbeafe; color: #1e40af; padding: 0.5rem 1rem; border-radius: 0.25rem; display: inline-block;">
                                    Available
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="../dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
