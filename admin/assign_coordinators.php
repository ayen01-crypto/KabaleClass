<?php
require __DIR__ . '/../includes/db.php';
ensure_session();

// Only allow coordinators to access this page
if (!is_logged_in() || $_SESSION['user']['role'] !== 'coordinator') {
    header('Location: /login.php');
    exit;
}

$message = '';
$error = '';

// Get all courses for the dropdown
$courses = [];
try {
    $stmt = $pdo->query('SELECT course_id, course_code, course_name FROM courses ORDER BY course_code');
    $courses = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Unable to load courses.';
}

// Get all students
$students = [];
try {
    $stmt = $pdo->query('SELECT user_id, name, email, role FROM users WHERE role = "student" ORDER BY name');
    $students = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Unable to load students.';
}

// Handle role assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'], $_POST['course_id'], $_POST['year'])) {
    $student_id = (int)$_POST['student_id'];
    $course_id = (int)$_POST['course_id'];
    $year = (int)$_POST['year'];
    
    if ($year < 1 || $year > 5) {
        $error = 'Invalid year selected.';
    } else {
        try {
            $pdo->prepare('UPDATE users SET role = ?, coordinator_course_id = ?, coordinator_year = ? WHERE user_id = ?')
                ->execute(['coordinator', $course_id, $year, $student_id]);
            $message = 'Student successfully promoted to coordinator!';
            // Refresh students list
            $stmt = $pdo->query('SELECT user_id, name, email, role FROM users WHERE role = "student" ORDER BY name');
            $students = $stmt->fetchAll();
        } catch (Exception $e) {
            $error = 'Error updating student: ' . $e->getMessage();
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<main>
    <div class="container">
        <div style="max-width: 1000px; margin: 2rem auto;">
            <h1>👥 Assign Coordinator Roles</h1>
            <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                Promote registered students to coordinator roles and assign their courses and years.
            </p>
            
            <?php if ($message): ?>
                <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    ✓ <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    ✗ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Assignment Form -->
            <div style="background: var(--bg-secondary); padding: 2rem; border-radius: 0.5rem; margin-bottom: 2rem;">
                <h2 style="margin-top: 0;">Quick Assign Coordinator</h2>
                
                <form method="post" style="display: grid; gap: 1rem;">
                    <div>
                        <label for="student_id" style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Select Student</label>
                        <select id="student_id" name="student_id" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-light); border-radius: 0.25rem;">
                            <option value="">-- Choose a student --</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['user_id']; ?>">
                                    <?php echo htmlspecialchars($student['name']) . ' (' . htmlspecialchars($student['email']) . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label for="course_id" style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Course to Coordinate</label>
                        <select id="course_id" name="course_id" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-light); border-radius: 0.25rem;">
                            <option value="">-- Choose a course --</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?php echo $course['course_id']; ?>">
                                    <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label for="year" style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Year to Coordinate</label>
                        <select id="year" name="year" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-light); border-radius: 0.25rem;">
                            <option value="">-- Choose a year --</option>
                            <option value="1">Year 1</option>
                            <option value="2">Year 2</option>
                            <option value="3">Year 3</option>
                            <option value="4">Year 4</option>
                            <option value="5">Year 5</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem; font-size: 1rem;">
                        🎓 Assign as Coordinator
                    </button>
                </form>
            </div>
            
            <!-- Students List -->
            <div style="background: var(--bg-secondary); padding: 2rem; border-radius: 0.5rem;">
                <h2 style="margin-top: 0;">Available Students (<?php echo count($students); ?>)</h2>
                
                <?php if (empty($students)): ?>
                    <p style="color: var(--text-secondary); text-align: center; padding: 2rem;">
                        No students available. All registered students have been assigned coordinator roles or there are no students.
                    </p>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 2px solid var(--border-light);">
                                    <th style="text-align: left; padding: 1rem; font-weight: bold;">Student Name</th>
                                    <th style="text-align: left; padding: 1rem; font-weight: bold;">Email</th>
                                    <th style="text-align: center; padding: 1rem; font-weight: bold;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr style="border-bottom: 1px solid var(--border-light);">
                                        <td style="padding: 1rem;">
                                            <?php echo htmlspecialchars($student['name']); ?>
                                        </td>
                                        <td style="padding: 1rem;">
                                            <?php echo htmlspecialchars($student['email']); ?>
                                        </td>
                                        <td style="padding: 1rem; text-align: center;">
                                            <span style="background: #dbeafe; color: #1e40af; padding: 0.25rem 0.75rem; border-radius: 0.25rem; display: inline-block; font-size: 0.9rem;">
                                                Student
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin: 2rem 0;">
                <a href="/dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
