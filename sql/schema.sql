-- KabaleClass SQL schema
CREATE DATABASE IF NOT EXISTS `kabaleclass` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `kabaleclass`;

CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student','lecturer','coordinator') NOT NULL DEFAULT 'student',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `courses` (
  `course_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_code` VARCHAR(20) NOT NULL,
  `course_name` VARCHAR(100) NOT NULL,
  `lecturer_id` INT NULL,
  `semester` VARCHAR(20) NOT NULL
);

CREATE TABLE `lectures` (
  `lecture_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_id` INT NOT NULL,
  `room` VARCHAR(50) NOT NULL,
  `date_time` DATETIME NOT NULL,
  `status` ENUM('upcoming','ongoing','completed') DEFAULT 'upcoming'
);

CREATE TABLE `attendance` (
  `attendance_id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `lecture_id` INT NOT NULL,
  `date_marked` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_attendance` (`student_id`,`lecture_id`)
);

CREATE TABLE `announcements` (
  `announcement_id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `coordinator_id` INT NOT NULL,
  `target_course_id` INT NULL,
  `date_posted` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `notifications` (
  `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
  `recipient_email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `body` TEXT NOT NULL,
  `sent_at` TIMESTAMP NULL DEFAULT NULL
);

-- Enrollment table: links students to courses for targeted notifications
CREATE TABLE `course_enrollments` (
  `enrollment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_course_student` (`course_id`,`student_id`)
);
