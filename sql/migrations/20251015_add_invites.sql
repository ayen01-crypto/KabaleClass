-- Migration: create invites table for enrollment invitation flow
CREATE TABLE IF NOT EXISTS `invites` (
  `invite_id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(100) NOT NULL,
  `course_id` INT NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `expires_at` DATETIME NULL,
  `used` TINYINT(1) DEFAULT 0,
  `sent_at` TIMESTAMP NULL DEFAULT NULL,
  INDEX (`email`),
  INDEX (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
