-- Blog System Migration
-- Date: 2025-01-15
-- Description: Create blog system for announcements and posts

-- Create blogs table
CREATE TABLE IF NOT EXISTS `blogs` (
  `blog_id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `image_path` VARCHAR(500) NULL,
  `author_id` INT NOT NULL,
  `author_name` VARCHAR(100) NOT NULL,
  `author_role` ENUM('student','lecturer','coordinator') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` ENUM('published','draft') DEFAULT 'published',
  `views` INT DEFAULT 0,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
);

-- Create blog categories table
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `category_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create blog_category_assignments table
CREATE TABLE IF NOT EXISTS `blog_category_assignments` (
  `assignment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `blog_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`blog_id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`category_id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_blog_category` (`blog_id`, `category_id`)
);

-- Create blog comments table
CREATE TABLE IF NOT EXISTS `blog_comments` (
  `comment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `blog_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `comment` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('approved','pending','rejected') DEFAULT 'pending',
  FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`blog_id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
);

-- Insert default blog categories
INSERT INTO `blog_categories` (`name`, `description`) VALUES
('General Announcements', 'General university announcements and news'),
('Academic Updates', 'Academic calendar, exam schedules, and academic news'),
('Student Life', 'Student activities, events, and campus life'),
('Research & Innovation', 'Research findings, innovations, and academic achievements'),
('Health & Wellness', 'Health tips, wellness programs, and medical updates'),
('Technology', 'Technology updates, IT services, and digital learning'),
('Sports & Recreation', 'Sports events, recreational activities, and fitness'),
('Career & Development', 'Career opportunities, internships, and professional development');

-- Create indexes for better performance
CREATE INDEX `idx_blogs_author` ON `blogs`(`author_id`);
CREATE INDEX `idx_blogs_created` ON `blogs`(`created_at`);
CREATE INDEX `idx_blogs_status` ON `blogs`(`status`);
CREATE INDEX `idx_blog_comments_blog` ON `blog_comments`(`blog_id`);
CREATE INDEX `idx_blog_comments_user` ON `blog_comments`(`user_id`);
CREATE INDEX `idx_blog_comments_status` ON `blog_comments`(`status`);
