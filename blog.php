<?php
require __DIR__ . '/includes/db.php';
ensure_session();

$user = is_logged_in() ? $_SESSION['user'] : null;
$errors = [];
$success = [];

// Handle blog post creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_blog') {
    if (!$user) {
        $errors[] = 'You must be logged in to create a blog post.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        
        if (empty($title)) $errors[] = 'Title is required.';
        if (empty($content)) $errors[] = 'Content is required.';
        
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/blog_images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $filename = uniqid() . '_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $upload_path;
                } else {
                    $errors[] = 'Failed to upload image.';
                }
            } else {
                $errors[] = 'Invalid image format. Allowed: JPG, PNG, GIF, WebP';
            }
        }
        
        if (empty($errors)) {
            try {
                $pdo->beginTransaction();
                
                $stmt = $pdo->prepare('INSERT INTO blogs (title, content, image_path, author_id, author_name, author_role) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$title, $content, $image_path, $user['id'], $user['name'], $user['role']]);
                $blog_id = $pdo->lastInsertId();
                
                if ($category_id) {
                    $stmt = $pdo->prepare('INSERT INTO blog_category_assignments (blog_id, category_id) VALUES (?, ?)');
                    $stmt->execute([$blog_id, $category_id]);
                }
                
                $pdo->commit();
                $success[] = 'Blog post created successfully!';
                
                // Clear form data
                $_POST = [];
                
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Failed to create blog post. Please try again.';
            }
        }
    }
}

// Get blog categories
$categories = [];
try {
    $stmt = $pdo->query('SELECT * FROM blog_categories ORDER BY name');
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $errors[] = 'Unable to load categories.';
}

// Get recent blogs
$blogs = [];
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

try {
    $stmt = $pdo->prepare('SELECT b.*, bc.name as category_name 
                          FROM blogs b 
                          LEFT JOIN blog_category_assignments bca ON b.blog_id = bca.blog_id 
                          LEFT JOIN blog_categories bc ON bca.category_id = bc.category_id 
                          WHERE b.status = "published" 
                          ORDER BY b.created_at DESC 
                          LIMIT ? OFFSET ?');
    $stmt->execute([$limit, $offset]);
    $blogs = $stmt->fetchAll();
    
    // Get total count for pagination
    $stmt = $pdo->query('SELECT COUNT(*) FROM blogs WHERE status = "published"');
    $total_blogs = $stmt->fetchColumn();
    $total_pages = ceil($total_blogs / $limit);
    
} catch (Exception $e) {
    $errors[] = 'Unable to load blogs.';
}

require __DIR__ . '/includes/header.php';
?>

<main>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">📝 KabaleClass Blog</h1>
            <p class="dashboard-subtitle">Stay updated with the latest news, announcements, and insights from Kabale University</p>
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

        <!-- Create Blog Post Form -->
        <?php if ($user): ?>
            <div class="dashboard-card" style="margin-bottom: 3rem;">
                <h3 class="card-title">✍️ Create New Blog Post</h3>
                <p class="card-description">Share your thoughts, announcements, or updates with the KabaleClass community</p>
                
                <form method="post" enctype="multipart/form-data" style="margin-top: 1.5rem;">
                    <input type="hidden" name="action" value="create_blog">
                    
                    <div class="form-group">
                        <label for="title">Post Title</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                               placeholder="Enter a compelling title for your post">
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id">
                            <option value="">Select a category (optional)</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['category_id']; ?>" 
                                        <?php echo (($_POST['category_id'] ?? '') == $category['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea id="content" name="content" rows="8" required 
                                  placeholder="Write your blog post content here..."><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Featured Image (Optional)</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.25rem; display: block;">
                            Supported formats: JPG, PNG, GIF, WebP (Max 5MB)
                        </small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Publish Blog Post</button>
                </form>
            </div>
        <?php else: ?>
            <div class="dashboard-card" style="margin-bottom: 3rem; text-align: center;">
                <h3 class="card-title">👋 Welcome to KabaleClass Blog</h3>
                <p class="card-description">Join our community to read and share blog posts. <a href="login.php">Login</a> or <a href="register.php">Register</a> to start posting!</p>
            </div>
        <?php endif; ?>

        <!-- Blog Posts -->
        <div class="dashboard-header">
            <h2 style="font-size: 1.875rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Recent Posts</h2>
            <p style="color: var(--text-secondary);">Latest updates from the KabaleClass community</p>
        </div>

        <?php if (empty($blogs)): ?>
            <div class="dashboard-card" style="text-align: center;">
                <h3 style="color: var(--text-secondary); margin-bottom: 1rem;">📭 No Blog Posts Yet</h3>
                <p style="color: var(--text-secondary);">Be the first to share something with the community!</p>
            </div>
        <?php else: ?>
            <div class="live-list">
                <?php foreach ($blogs as $blog): ?>
                    <div class="dynamic-card live-item">
                        <?php if ($blog['image_path']): ?>
                            <div style="margin-bottom: 1rem;">
                                <img src="<?php echo htmlspecialchars($blog['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($blog['title']); ?>" 
                                     style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md);">
                            </div>
                        <?php endif; ?>
                        
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                            <div style="font-size: 1.5rem;">📝</div>
                            <div>
                                <h4 style="margin: 0; font-size: 1.125rem; font-weight: 700; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($blog['title']); ?>
                                </h4>
                                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">
                                    By <?php echo htmlspecialchars($blog['author_name']); ?> 
                                    (<?php echo ucfirst(htmlspecialchars($blog['author_role'])); ?>)
                                </p>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <p style="color: var(--text-primary); line-height: 1.6; margin: 0;">
                                <?php echo nl2br(htmlspecialchars(substr($blog['content'], 0, 200))); ?>
                                <?php if (strlen($blog['content']) > 200): ?>...<?php endif; ?>
                            </p>
                        </div>
                        
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span style="font-size: 0.875rem;">📅</span>
                                <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                    <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                                </span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span style="font-size: 0.875rem;">👁️</span>
                                <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                    <?php echo number_format($blog['views'] ?? 0); ?> views
                                </span>
                            </div>
                        </div>
                        
                        <?php if ($blog['category_name']): ?>
                            <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.25rem 0.75rem; background: var(--primary-color); color: white; border-radius: var(--radius-lg); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                <span>🏷️</span>
                                <span><?php echo htmlspecialchars($blog['category_name']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div style="text-align: center; margin-top: 3rem;">
                    <div style="display: inline-flex; gap: 0.5rem; align-items: center;">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="btn btn-secondary">← Previous</a>
                        <?php endif; ?>
                        
                        <span style="padding: 0.5rem 1rem; background: var(--border-light); border-radius: var(--radius-md); color: var(--text-primary);">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                        </span>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next →</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="index.php" class="btn btn-secondary">← Back to Home</a>
            <?php if ($user): ?>
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
