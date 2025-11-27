<?php
require __DIR__ . '/includes/db.php';
ensure_session();
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];

// Get user's course information
$courseInfo = null;
if ($user['role'] === 'student' && isset($user['course_id']) && $user['course_id']) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
    $stmt->execute([$user['course_id']]);
    $courseInfo = $stmt->fetch();
} elseif ($user['role'] === 'lecturer' && isset($user['course_id']) && $user['course_id']) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
    $stmt->execute([$user['course_id']]);
    $courseInfo = $stmt->fetch();
} elseif ($user['role'] === 'coordinator' && isset($user['coordinator_course_id']) && $user['coordinator_course_id']) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
    $stmt->execute([$user['coordinator_course_id']]);
    $courseInfo = $stmt->fetch();
}

require __DIR__ . '/includes/header.php';
?>
<main>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p class="dashboard-subtitle">Here's what's happening in your academic world</p>
            <span class="role-badge"><?php echo ucfirst(htmlspecialchars($user['role'])); ?></span>
            
            <?php if ($courseInfo): ?>
                <div style="margin-top: 1rem; padding: 1rem; background: var(--border-light); border-radius: var(--radius-md); display: inline-block;">
                    <strong>Course:</strong> <?php echo htmlspecialchars($courseInfo['course_code'] . ' - ' . $courseInfo['course_name']); ?>
                    <?php if ($user['role'] === 'student' && isset($user['year_of_study'])): ?>
                        | <strong>Year:</strong> <?php echo htmlspecialchars($user['year_of_study']); ?>
                    <?php elseif ($user['role'] === 'coordinator' && isset($user['coordinator_year'])): ?>
                        | <strong>Coordinating Year:</strong> <?php echo htmlspecialchars($user['coordinator_year']); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-grid">
            <!-- Blog Card for All Users -->
            <div class="dashboard-card">
                <h3 class="card-title">📝 Blog & Announcements</h3>
                <p class="card-description">Read and share blog posts, announcements, and updates with the KabaleClass community.</p>
                <div class="card-actions">
                    <a href="blog.php">View Blog</a>
                    <a href="blog.php" class="btn-secondary">Create Post</a>
                </div>
            </div>
            
            <?php if ($user['role'] === 'student'): ?>
                <div class="dashboard-card">
                    <h3 class="card-title">📚 My Courses</h3>
                    <p class="card-description">Access your enrolled courses and view course materials, assignments, and announcements.</p>
                    <div class="card-actions">
                        <a href="student/attendance.php">View Courses</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">✅ Mark Attendance</h3>
                    <p class="card-description">Mark your attendance for today's lectures and view your attendance history.</p>
                    <div class="card-actions">
                        <a href="student/attendance.php">Mark Attendance</a>
                        <a href="#" class="btn-secondary">View History</a>
                    </div>
                </div>
                
        <?php elseif ($user['role'] === 'lecturer'): ?>
                <div class="dashboard-card">
                    <h3 class="card-title">📖 My Courses</h3>
                    <p class="card-description">Manage your courses, view student enrollments, and access course materials.</p>
                    <div class="card-actions">
                        <a href="lecturer/attendance.php">View My Courses</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">📊 Attendance Management</h3>
                    <p class="card-description">Track student attendance for your lectures and generate attendance reports.</p>
                    <div class="card-actions">
                        <a href="lecturer/attendance.php">View Attendance</a>
                    </div>
                </div>
                
        <?php elseif ($user['role'] === 'coordinator'): ?>
                <div class="dashboard-card">
                    <h3 class="card-title">📚 Course Management</h3>
                    <p class="card-description">Create, edit, and manage courses across the university. Set up course structures and requirements.</p>
                    <div class="card-actions">
                        <a href="coordinator/courses.php">Manage Courses</a>
                        <a href="coordinator/create_course.php" class="btn-secondary">Create Course</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">📅 Lecture Scheduling</h3>
                    <p class="card-description">Schedule lectures, assign rooms, and manage the academic calendar for all courses.</p>
                    <div class="card-actions">
                        <a href="coordinator/lectures.php">Schedule Lectures</a>
                        <a href="coordinator/create_lecture.php" class="btn-secondary">Create Lecture</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">👥 Student Management</h3>
                    <p class="card-description">Manage student enrollments, send course invitations, and track student progress.</p>
                    <div class="card-actions">
                        <a href="coordinator/course_management.php">Course Management</a>
                        <a href="coordinator/manage_enrollments.php">Manage Enrollments</a>
                        <a href="coordinator/invites.php" class="btn-secondary">Manage Invites</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">📢 Communications</h3>
                    <p class="card-description">Send announcements to students and lecturers, and manage university-wide communications.</p>
                    <div class="card-actions">
                        <a href="coordinator/announcements.php">Post Announcement</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3 class="card-title">📈 Reports & Analytics</h3>
                    <p class="card-description">Generate comprehensive reports on attendance, course performance, and academic statistics.</p>
                    <div class="card-actions">
                        <a href="#" class="btn-secondary">Generate Reports</a>
                    </div>
                </div>
        <?php endif; ?>
        </div>
        
        <section style="margin-top: 3rem;">
            <div class="dashboard-header">
                <h2 style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Upcoming Lectures</h2>
                <p style="color: var(--text-secondary);">Stay updated with your upcoming academic schedule</p>
            </div>
        <div id="upcoming-lectures"></div>
    </section>
        
        <div style="text-align: center; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
            <a href="logout.php" class="btn btn-secondary">Sign Out</a>
        </div>
    </div>
    <script src="/assets/app.js"></script>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
