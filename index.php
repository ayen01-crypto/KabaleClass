<?php
require __DIR__ . '/includes/db.php';
ensure_session();
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
require __DIR__ . '/includes/header.php';
?>
<main>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Welcome to KabaleClass</h1>
            <p class="dashboard-subtitle">Your comprehensive learning management system for Kabale University</p>
        </div>
        
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3 class="card-title">For Students</h3>
                <p class="card-description">Access your courses, mark attendance, and stay updated with announcements from your lecturers.</p>
                <div class="card-actions">
                    <a href="login.php">Student Login</a>
                    <a href="register.php" class="btn-secondary">Register as Student</a>
                </div>
            </div>
            
            <div class="dashboard-card">
                <h3 class="card-title">For Lecturers</h3>
                <p class="card-description">Manage your courses, track attendance, and communicate with your students effectively.</p>
                <div class="card-actions">
                    <a href="login.php">Lecturer Login</a>
                    <a href="register.php" class="btn-secondary">Register as Lecturer</a>
                </div>
            </div>
            
            <div class="dashboard-card">
                <h3 class="card-title">For Coordinators</h3>
                <p class="card-description">Oversee course management, schedule lectures, and coordinate academic activities across the university.</p>
                <div class="card-actions">
                    <a href="login.php">Coordinator Login</a>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <p style="color: var(--text-secondary); font-size: 1.1rem;">
                Ready to get started? <a href="register.php" style="font-weight: 600;">Create your account</a> or 
                <a href="login.php" style="font-weight: 600;">sign in</a> to access your dashboard.
            </p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
