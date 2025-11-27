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
- Lecture scheduling and attendance tracking
- **Announcements system** - Target specific programme/class or broadcast to all
- Email notifications (PHPMailer with SMTP support)
- Blog system for university news
- Invitation system for students and lecturers
- 8 Faculties with 92 programmes (pre-defined, assigned at registration)

## Recent Changes
- **Nov 27, 2025**: Complete Replit setup & Registration System Refactor
  - Installed PHP 8.4 with required extensions (PDO, SQLite, mbstring, curl, openssl)
  - Converted MySQL database to SQLite
  - Created router.php for PHP built-in server
  - Set up workflow to run on port 5000
  - Installed Composer and PHPMailer dependencies
  - Created coordinator seed account
  - Fixed asset paths (removed `/Kabale Class/` prefix)
  - Added faculties table (8 faculties)
  - Seeded 92 academic programmes from Kabale University across all faculties
  - Created courses table for semester-based course offerings
  - Fixed undefined array key warnings with proper isset() checks
  - Created blog tables (blogs, blog_categories, blog_category_assignments)
  - Fixed SQLite compatibility: replaced MySQL's NOW() with CURRENT_TIMESTAMP
  - **Refactored Registration System (NEW):**
    - Removed course/year selection from student registration
    - Students now select programme of study directly (92 options)
    - Simplified student data collection (only name, email, password, programme)
    - Coordinators handle course enrollment AFTER registration
    - Removed auto-enrollment in courses (coordinators control this)
    - Created API endpoint: `/api/get_programmes_by_faculty.php`

## Registration & Student Enrolment

**Student Registration Flow (Refactored - Nov 27):**
- **Step 1:** Select Faculty
- **Step 2:** Select Programme of Study (cascading dropdown - programmes filter by selected faculty)
- NO course selection during registration
- Courses are managed by Coordinators and Lecturers
- Students enroll in courses after registration (coordinator assigns)

**Student Data:**
- Role-based registration: Student, Lecturer, Coordinator
- Students store: name, email, password, role, faculty_id, programme_id
- Lecturers store: faculty, department, course_unit, handling_year
- Coordinators manage: course assignments and semester structure

**How It Works:**
1. Student selects Faculty → AJAX loads programmes for that faculty
2. Student selects Programme → Stored as their course_id and programme_id
3. No automatic course enrollment - Coordinator manages course assignments later

## Architecture
- **Frontend**: PHP with custom CSS (assets/style.css), AJAX for dynamic dropdowns
- **Backend**: PHP with PDO for database access
- **Database**: SQLite (8 faculties, 92 programmes, courses table)
- **Email**: PHPMailer (optional, falls back to PHP mail())

## Key API Endpoints
- `GET /api/get_programmes_by_faculty.php?faculty_id=X` - Returns programmes for selected faculty (AJAX cascading dropdowns)
  - Example: `/api/get_programmes_by_faculty.php?faculty_id=1`
  - Returns: `[{course_id, course_code, course_name}, ...]`
- `GET /api/upcoming_lectures.php` - Returns upcoming lectures
- `GET /api/auto_send_announcements.php` - Sends queued announcements

## Development
The application runs on PHP's built-in development server configured to listen on 0.0.0.0:5000. The workflow "Start PHP Server" automatically starts the server.

## Email & Communications System
The application includes an automated email service with the following features:

### Auto Email Sending:
- **Registration Confirmation**: Sent when users register
- **Announcement Notifications**: Sent to specific programme/class or all students
- **Lecture Reminders**: Sent before scheduled lectures
- **Invitation Emails**: Sent to invited students/lecturers
- **Attendance Reminders**: Sent to encourage attendance marking
- **Password Reset**: Sent for account recovery

### Communications (Announcements):
- **Target Programme/Class**: Select specific programme (class) to send announcements
- **Broadcast Option**: Send to all students university-wide
- **Automatic Email Delivery**: Uses EmailService for instant delivery
- **Email Queue Tracking**: All communications logged in email_queue table

### Email Configuration:
- Uses PHPMailer with SMTP support
- Fallback to PHP mail() if SMTP unavailable
- Configure SMTP in `config.local.php` under the `smtp` key
- Email templates with professional HTML formatting
- Email queue table for tracking and scheduling

### Technical Details:
- `EmailService` class in `includes/EmailService.php`
- Auto-send announcements API at `/api/auto_send_announcements.php`
- Email logging in notifications table
- Target audience selected by programme_id in users table

## Deployment
Deployment is configured and ready. Use the Publish button in Replit to make your app live.
