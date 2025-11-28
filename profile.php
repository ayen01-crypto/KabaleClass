<?php
require __DIR__ . '/includes/db.php';
ensure_session();

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$profilePicture = $user['profile_picture'] ?? null;

// Fetch full user details from database
try {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $fullUser = $stmt->fetch();
} catch (Exception $e) {
    $fullUser = $user;
}

require __DIR__ . '/includes/header.php';
?>

<main>
    <div class="container">
        <div style="max-width: 600px; margin: 2rem auto;">
            <h1>My Profile</h1>
            
            <!-- Profile Picture Section -->
            <div style="text-align: center; margin: 2rem 0; padding: 2rem; background: var(--bg-secondary); border-radius: 0.5rem;">
                <div id="profile-picture-display" style="margin-bottom: 1.5rem;">
                    <?php if ($profilePicture): ?>
                        <img src="/uploads/profile_pictures/<?php echo htmlspecialchars($profilePicture); ?>" 
                             alt="Profile Picture" 
                             style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color);">
                    <?php else: ?>
                        <div style="width: 150px; height: 150px; border-radius: 50%; background: var(--border-light); margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            👤
                        </div>
                    <?php endif; ?>
                </div>
                
                <div style="margin: 1.5rem 0;">
                    <input type="file" id="profile-picture-input" accept="image/*" style="display: none;">
                    <button onclick="document.getElementById('profile-picture-input').click()" class="btn btn-primary" style="margin: 0.5rem;">
                        <?php echo $profilePicture ? 'Change Picture' : 'Upload Picture'; ?>
                    </button>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.5rem;">
                        Max 5MB. JPEG, PNG, GIF, or WebP
                    </p>
                </div>
                
                <div id="upload-status" style="margin-top: 1rem; display: none;"></div>
            </div>
            
            <!-- User Information -->
            <div style="padding: 2rem; background: var(--bg-secondary); border-radius: 0.5rem; margin-bottom: 2rem;">
                <h2 style="margin-top: 0;">Personal Information</h2>
                
                <div style="margin: 1rem 0;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Full Name</label>
                    <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem; border: 1px solid var(--border-light);">
                        <?php echo htmlspecialchars($fullUser['name'] ?? 'N/A'); ?>
                    </p>
                </div>
                
                <div style="margin: 1rem 0;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Email Address</label>
                    <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem; border: 1px solid var(--border-light);">
                        <?php echo htmlspecialchars($fullUser['email'] ?? 'N/A'); ?>
                    </p>
                </div>
                
                <div style="margin: 1rem 0;">
                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Role</label>
                    <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem; border: 1px solid var(--border-light);">
                        <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.75rem; border-radius: 0.25rem; display: inline-block;">
                            <?php echo ucfirst(htmlspecialchars($fullUser['role'] ?? 'N/A')); ?>
                        </span>
                    </p>
                </div>
            </div>
            
            <!-- Role-Specific Information -->
            <?php if ($fullUser['role'] === 'student'): ?>
                <div style="padding: 2rem; background: var(--bg-secondary); border-radius: 0.5rem; margin-bottom: 2rem;">
                    <h2 style="margin-top: 0;">Academic Information</h2>
                    
                    <?php if (!empty($fullUser['faculty_id'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Faculty ID</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['faculty_id']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['course_id'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Programme ID</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['course_id']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['year_of_study'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Year of Study</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                Year <?php echo htmlspecialchars($fullUser['year_of_study']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php elseif ($fullUser['role'] === 'lecturer'): ?>
                <div style="padding: 2rem; background: var(--bg-secondary); border-radius: 0.5rem; margin-bottom: 2rem;">
                    <h2 style="margin-top: 0;">Academic Information</h2>
                    
                    <?php if (!empty($fullUser['faculty'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Faculty</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['faculty']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['department'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Department</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['department']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['course_unit'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Course Unit</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['course_unit']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['handling_year'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Handling Year</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                Year <?php echo htmlspecialchars($fullUser['handling_year']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php elseif ($fullUser['role'] === 'coordinator'): ?>
                <div style="padding: 2rem; background: var(--bg-secondary); border-radius: 0.5rem; margin-bottom: 2rem;">
                    <h2 style="margin-top: 0;">Coordination Information</h2>
                    
                    <?php if (!empty($fullUser['coordinator_course_id'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Course ID to Coordinate</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                <?php echo htmlspecialchars($fullUser['coordinator_course_id']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($fullUser['coordinator_year'])): ?>
                        <div style="margin: 1rem 0;">
                            <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">Coordinating Year</label>
                            <p style="margin: 0; padding: 0.75rem; background: var(--bg-primary); border-radius: 0.25rem;">
                                Year <?php echo htmlspecialchars($fullUser['coordinator_year']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin: 2rem 0;">
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('profile-picture-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('profile_picture', file);
    
    const statusDiv = document.getElementById('upload-status');
    statusDiv.style.display = 'block';
    statusDiv.style.color = '#0066cc';
    statusDiv.textContent = 'Uploading...';
    
    fetch('/api/upload_profile_picture.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusDiv.style.color = '#16a34a';
            statusDiv.textContent = '✓ Profile picture updated successfully!';
            
            // Reload profile picture display
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            statusDiv.style.color = '#dc2626';
            statusDiv.textContent = '✗ Error: ' + (data.error || 'Unknown error');
        }
    })
    .catch(error => {
        statusDiv.style.color = '#dc2626';
        statusDiv.textContent = '✗ Upload failed: ' + error.message;
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
