-- Migration: add course_enrollments table and target_course_id to announcements
-- Run this against your existing kabaleclass database (phpMyAdmin or mysql CLI).
-- NOTE: The statements below are written for MySQL/MariaDB. If you use a different
-- RDBMS, adapt accordingly.

-- 1) Add target_course_id to announcements
-- MySQL 8.0+ supports ADD COLUMN IF NOT EXISTS; uncomment the preferred line.
-- ALTER TABLE `announcements` ADD COLUMN IF NOT EXISTS `target_course_id` INT NULL AFTER `coordinator_id`;

-- If your MySQL version does NOT support IF NOT EXISTS, run this check first and then add the column:
-- SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
--  WHERE table_schema = DATABASE() AND table_name = 'announcements' AND column_name = 'target_course_id';
-- If the result is 0, run:
-- ALTER TABLE `announcements` ADD COLUMN `target_course_id` INT NULL AFTER `coordinator_id`;

-- 2) Create course_enrollments table (safe with IF NOT EXISTS)
CREATE TABLE IF NOT EXISTS `course_enrollments` (
  `enrollment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_course_student` (`course_id`,`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) (Optional) Add foreign keys for referential integrity (uncomment to enable)
-- ALTER TABLE `course_enrollments`
--   ADD CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE;
-- ALTER TABLE `course_enrollments`
--   ADD CONSTRAINT `fk_enroll_student` FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE;

-- End migration
