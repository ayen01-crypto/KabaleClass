<?php
require __DIR__ . '/includes/db.php';
ensure_session();

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$elearning_url = 'https://elearning.kab.ac.ug/';

require __DIR__ . '/includes/header.php';
?>

<main>
    <div class="container">
        <div style="padding: 2rem;">
            <h1>E-Learning Platform</h1>
            <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                Access Kabale University's e-learning platform to view course materials, submit assignments, and participate in online classes.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin: 2rem 0;">
                
                <!-- E-Learning Platform Card -->
                <div class="dynamic-card" style="padding: 2rem; text-align: center;">
                    <h3 style="margin-bottom: 1rem;">📚 Main E-Learning Platform</h3>
                    <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">
                        Access all course materials, lectures, and assignments
                    </p>
                    <a href="<?php echo htmlspecialchars($elearning_url); ?>" 
                       target="_blank" 
                       class="btn btn-primary" 
                       style="display: inline-block; text-decoration: none;">
                        Open E-Learning Platform
                    </a>
                </div>
                
                <!-- Quick Links Card -->
                <div class="dynamic-card" style="padding: 2rem;">
                    <h3 style="margin-bottom: 1rem;">🔗 Quick Links</h3>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 0.75rem;">
                            <a href="<?php echo htmlspecialchars($elearning_url); ?>login" 
                               target="_blank"
                               style="color: var(--primary-color); text-decoration: none;">
                                → E-Learning Login
                            </a>
                        </li>
                        <li style="margin-bottom: 0.75rem;">
                            <a href="<?php echo htmlspecialchars($elearning_url); ?>courses" 
                               target="_blank"
                               style="color: var(--primary-color); text-decoration: none;">
                                → My Courses
                            </a>
                        </li>
                        <li style="margin-bottom: 0.75rem;">
                            <a href="<?php echo htmlspecialchars($elearning_url); ?>assignments" 
                               target="_blank"
                               style="color: var(--primary-color); text-decoration: none;">
                                → Assignments
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo htmlspecialchars($elearning_url); ?>support" 
                               target="_blank"
                               style="color: var(--primary-color); text-decoration: none;">
                                → Help & Support
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Info Card -->
                <div class="dynamic-card" style="padding: 2rem;">
                    <h3 style="margin-bottom: 1rem;">ℹ️ About E-Learning</h3>
                    <p style="color: var(--text-secondary); margin: 0;">
                        The e-learning platform provides access to:
                    </p>
                    <ul style="margin-top: 1rem; padding-left: 1.5rem; color: var(--text-secondary);">
                        <li>Lecture recordings</li>
                        <li>Course materials</li>
                        <li>Online assignments</li>
                        <li>Discussion forums</li>
                        <li>Grades and feedback</li>
                    </ul>
                </div>
            </div>
            
            <div style="margin-top: 3rem; padding: 1.5rem; background: var(--bg-secondary); border-radius: 0.5rem;">
                <h3 style="margin-top: 0;">📌 Important Notes</h3>
                <ul style="color: var(--text-secondary);">
                    <li>Your e-learning account is linked to your email: <strong><?php echo htmlspecialchars($user['email']); ?></strong></li>
                    <li>Use the same email and password to log into the e-learning platform</li>
                    <li>For technical issues, contact the IT Support team</li>
                    <li>Check your course schedule regularly for announcements and deadlines</li>
                </ul>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
