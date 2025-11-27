# KabaleClass - Academic Management System

## Overview
KabaleClass is a PHP-based academic management system for Kabale University. It provides role-based access for students, lecturers, and coordinators to manage courses, attendance, announcements, and more.

## Project Setup (Replit Environment)

### Current Configuration
- **Language**: PHP 8.4
- **Database**: SQLite (converted from MySQL for Replit compatibility)
- **Port**: 5000 (frontend web server)
- **Package Manager**: Composer
- **Dependencies**: PHPMailer for email functionality

### Database
The project originally used MySQL but has been converted to SQLite for the Replit environment. The database file is located at `database.sqlite` and contains the following tables:
- users
- programmes (92 academic programmes for registration)
- courses (semester-based course offerings)
- lectures
- attendance
- announcements
- notifications
- course_enrollments
- invites
- blog_posts
- faculties
- blog_categories

### Key Files
- `router.php` - PHP built-in server router for handling requests
- `config.local.php` - Local configuration file (SQLite database settings)
- `setup_sqlite.php` - Database setup script for SQLite
- `seed.php` - Seeds the coordinator account

### Default Credentials
- **Email**: coordinator@kab.ac.ug
- **Password**: Password123!

### Features
- Email-restricted registration (@kab.ac.ug only) with faculty/programme selection
- Role-based dashboards (student, lecturer, coordinator)
- Lecture scheduling
- Attendance tracking
- Announcements system
- Email notifications (PHPMailer)
- Blog system
- Invitation system for students and lecturers
- 8 Faculties with 92 programmes (pre-defined, assigned at registration)

## Recent Changes
- **Nov 27, 2025**: Complete Replit setup
  - Installed PHP 8.4 with required extensions (PDO, SQLite, mbstring, curl, openssl)
  - Converted MySQL database to SQLite
  - Created router.php for PHP built-in server
  - Set up workflow to run on port 5000
  - Installed Composer and PHPMailer dependencies
  - Created coordinator seed account
  - Fixed asset paths (removed `/Kabale Class/` prefix)
  - Added faculties table (8 faculties)
  - Added programmes table with 92 academic programmes (assigned at registration)
  - Created courses table for semester-based course offerings
  - Fixed undefined array key warnings with proper isset() checks
  - Created blog tables (blogs, blog_categories, blog_category_assignments)
  - Fixed SQLite compatibility: replaced MySQL's NOW() with CURRENT_TIMESTAMP
  - Removed unnecessary coordinator course management (programmes assigned at registration)

## Architecture
- **Frontend**: PHP with custom CSS (assets/style.css)
- **Backend**: PHP with PDO for database access
- **Database**: SQLite (originally MySQL)
- **Email**: PHPMailer (optional, falls back to PHP mail())

## Development
The application runs on PHP's built-in development server configured to listen on 0.0.0.0:5000. The workflow "Start PHP Server" automatically starts the server.

## Deployment
Not yet configured. The application is ready for deployment configuration.
