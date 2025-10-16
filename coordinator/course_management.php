<?php
require __DIR__ . '/../includes/db.php';
ensure_session();
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') {
    header('Location: ../login.php');
    exit;
}

$user = $_SESSION['user'];
$errors = [];
$success = [];

// Get coordinator's assigned course and year
$stmt = $pdo->prepare('SELECT c.*, u.name as coordinator_name FROM users u 
                      LEFT JOIN courses c ON u.coordinator_course_id = c.course_id 
                      WHERE u.user_id = ?');
$stmt->execute([$user['id']]);
$coordinatorInfo = $stmt->fetch();

if (!$coordinatorInfo || !$coordinatorInfo['coordinator_course_id']) {
    $errors[] = 'You are not assigned to coordinate any course. Please contact the administrator.';
}

// Get all students enrolled in the coordinator's course and year
$students = [];
if ($coordinatorInfo && $coordinatorInfo['coordinator_course_id']) {
    $stmt = $pdo->prepare('SELECT u.*, ce.enrolled_at 
                          FROM users u 
                          JOIN course_enrollments ce ON u.user_id = ce.student_id 
                          WHERE ce.course_id = ? AND u.year_of_study = ? AND u.role = "student"
                          ORDER BY u.name');
    $stmt->execute([$coordinatorInfo['coordinator_course_id'], $user['coordinator_year']]);
    $students = $stmt->fetchAll();
}

// Get all lecturers teaching the coordinator's course
$lecturers = [];
if ($coordinatorInfo && $coordinatorInfo['coordinator_course_id']) {
    $stmt = $pdo->prepare('SELECT u.* FROM users u 
                          WHERE u.course_id = ? AND u.role = "lecturer"
                          ORDER BY u.name');
    $stmt->execute([$coordinatorInfo['coordinator_course_id']]);
    $lecturers = $stmt->fetchAll();
}

// Handle student management actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'remove_student') {
        $student_id = (int)($_POST['student_id'] ?? 0);
        if ($student_id) {
            $stmt = $pdo->prepare('DELETE FROM course_enrollments WHERE student_id = ? AND course_id = ?');
            $stmt->execute([$student_id, $coordinatorInfo['coordinator_course_id']]);
            $success[] = 'Student removed from course successfully.';
            // Refresh students list
            $stmt = $pdo->prepare('SELECT u.*, ce.enrolled_at 
                                  FROM users u 
                                  JOIN course_enrollments ce ON u.user_id = ce.student_id 
                                  WHERE ce.course_id = ? AND u.year_of_study = ? AND u.role = "student"
                                  ORDER BY u.name');
            $stmt->execute([$coordinatorInfo['coordinator_course_id'], $user['coordinator_year']]);
            $students = $stmt->fetchAll();
        }
    } elseif ($action === 'add_student') {
        $email = trim($_POST['email'] ?? '');
        if ($email && str_ends_with($email, '@kab.ac.ug')) {
            // Check if student exists
            $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND role = "student"');
            $stmt->execute([$email]);
            $student = $stmt->fetch();
            
            if ($student) {
                // Check if already enrolled
                $stmt = $pdo->prepare('SELECT enrollment_id FROM course_enrollments WHERE student_id = ? AND course_id = ?');
                $stmt->execute([$student['user_id'], $coordinatorInfo['coordinator_course_id']]);
                if (!$stmt->fetch()) {
                    $stmt = $pdo->prepare('INSERT INTO course_enrollments (course_id, student_id) VALUES (?, ?)');
                    $stmt->execute([$coordinatorInfo['coordinator_course_id'], $student['user_id']]);
                    $success[] = 'Student added to course successfully.';
                    // Refresh students list
                    $stmt = $pdo->prepare('SELECT u.*, ce.enrolled_at 
                                          FROM users u 
                                          JOIN course_enrollments ce ON u.user_id = ce.student_id 
                                          WHERE ce.course_id = ? AND u.year_of_study = ? AND u.role = "student"
                                          ORDER BY u.name');
                    $stmt->execute([$coordinatorInfo['coordinator_course_id'], $user['coordinator_year']]);
                    $students = $stmt->fetchAll();
                } else {
                    $errors[] = 'Student is already enrolled in this course.';
                }
            } else {
                $errors[] = 'Student with this email not found.';
            }
        } else {
            $errors[] = 'Please enter a valid Kabale University email address.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<main>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Course Management</h1>
            <p class="dashboard-subtitle">Manage students and lecturers for your assigned course</p>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                <?php foreach ($errors as $error) echo "<li>".htmlspecialchars($error)."</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <ul>
                <?php foreach ($success as $msg) echo "<li>".htmlspecialchars($msg)."</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($coordinatorInfo && $coordinatorInfo['coordinator_course_id']): ?>
            <!-- Course Information -->
            <div class="dashboard-card" style="margin-bottom: 2rem;">
                <h3 class="card-title">📚 Course Information</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    <div>
                        <strong>Course Code:</strong> <?php echo htmlspecialchars($coordinatorInfo['course_code']); ?>
                    </div>
                    <div>
                        <strong>Course Name:</strong> <?php echo htmlspecialchars($coordinatorInfo['course_name']); ?>
                    </div>
                    <div>
                        <strong>Year Coordinating:</strong> Year <?php echo htmlspecialchars($user['coordinator_year']); ?>
                    </div>
                    <div>
                        <strong>Semester:</strong> <?php echo htmlspecialchars($coordinatorInfo['semester']); ?>
                    </div>
                </div>
            </div>

            <!-- Student Management -->
            <div class="dashboard-card" style="margin-bottom: 2rem;">
                <h3 class="card-title">👥 Student Management</h3>
                <p class="card-description">Manage students enrolled in your course for Year <?php echo htmlspecialchars($user['coordinator_year']); ?></p>
                
                <!-- Add Student Form -->
                <div style="background: var(--border-light); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--text-primary);">Add Student to Course</h4>
                    <form method="post" style="display: flex; gap: 1rem; align-items: end;">
                        <input type="hidden" name="action" value="add_student">
                        <div style="flex: 1;">
                            <label for="email">Student Email</label>
                            <input type="email" id="email" name="email" required placeholder="student@kab.ac.ug">
                        </div>
                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </form>
                </div>

                <!-- Students List -->
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                        <thead>
                            <tr style="background: var(--border-light);">
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Name</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Email</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Year</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Enrolled</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr>
                                    <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                                        No students enrolled in this course for Year <?php echo htmlspecialchars($user['coordinator_year']); ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($students as $student): ?>
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td style="padding: 0.75rem;">Year <?php echo htmlspecialchars($student['year_of_study']); ?></td>
                                        <td style="padding: 0.75rem;"><?php echo date('M j, Y', strtotime($student['enrolled_at'])); ?></td>
                                        <td style="padding: 0.75rem;">
                                            <form method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to remove this student from the course?')">
                                                <input type="hidden" name="action" value="remove_student">
                                                <input type="hidden" name="student_id" value="<?php echo $student['user_id']; ?>">
                                                <button type="submit" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Lecturer Management -->
            <div class="dashboard-card">
                <h3 class="card-title">👨‍🏫 Lecturer Management</h3>
                <p class="card-description">Lecturers assigned to your course</p>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                        <thead>
                            <tr style="background: var(--border-light);">
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Name</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Email</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color);">Course</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lecturers)): ?>
                                <tr>
                                    <td colspan="3" style="padding: 2rem; text-align: center; color: var(--text-secondary);">
                                        No lecturers assigned to this course
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lecturers as $lecturer): ?>
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($lecturer['name']); ?></td>
                                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($lecturer['email']); ?></td>
                                        <td style="padding: 0.75rem;"><?php echo htmlspecialchars($coordinatorInfo['course_code'] . ' - ' . $coordinatorInfo['course_name']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php else: ?>
            <div class="dashboard-card">
                <h3 class="card-title">⚠️ No Course Assigned</h3>
                <p class="card-description">You are not currently assigned to coordinate any course. Please contact the administrator to get assigned to a course.</p>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="../dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
