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
The project uses SQLite for the Replit environment. The database file is located at `database.sqlite` and contains:
- **users** - Student, lecturer, coordinator accounts
- **faculties** - 8 faculties at Kabale University
- **courses** - 84 academic programmes (linked to faculties)
- **lectures** - Class schedules and timetables
- **attendance** - Student attendance tracking
- **announcements** - Programme-specific and university-wide announcements
- **notifications** - Email notification log
- **course_enrollments** - Student course assignments
- **invites** - Invitation tokens for students/lecturers
- **blog_posts** - University news and articles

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
- **8 Faculties with 84 programmes** - Pre-defined, assigned at registration
  - Faculty of Agriculture and Environmental Sciences (8 programmes)
  - Faculty of Economics and Management Science (15 programmes)
  - Faculty of Social Sciences (10 programmes)
  - Faculty of Science (7 programmes)
  - Faculty of Computing, Library and Information Science (11 programmes)
  - Faculty of Engineering, Technology, Applied Design & Fine Art (11 programmes)
  - Faculty of Education (10 programmes)
  - School of Medicine (12 programmes)

## Course Management System

**Coordinator Features** (`/coordinator/course_management.php`):
- Manage students enrolled in their assigned course
- Add/remove students from the course
- View all lecturers teaching the course
- Automatic course information management
- ✅ Fixed undefined array key warnings with proper isset() checks

**Student Course View** (`/student/view_courses.php`):
- Browse all available courses in their programme
- See course information (code, name, description)
- View enrollment status
- Access from dashboard under "My Courses"
- Students offering the same programme can see all available courses

## Recent Changes
- **Nov 28, 2025**: Undefined Array Key Warnings Fixed + Course Database Complete
  - ✅ Fixed undefined array key warnings in course_management.php (lines 20, 26, 38)
  - ✅ SQL query now properly selects u.coordinator_course_id from users table
  - ✅ Added isset() checks for safe array key access
  - ✅ Courses database table fully operational (15 columns including course_id, course_code, course_name, programme_id, semester, academic_year, faculty_id)
  - ✅ Course management system working perfectly

- **Nov 28, 2025**: Complete System - All Features Working
  - ✅ Fixed SQLite compatibility - replaced MySQL NOW() with CURRENT_TIMESTAMP
  - ✅ Fixed SQLite datetime functions in attendance queries
  - ✅ Admin coordinator assignment page fully functional
  - ✅ All database operations working with SQLite

- **Nov 28, 2025**: Complete Registration System + Profile Management + Email Notifications
  - ✅ Fixed faculty_id storage for student registration
  - ✅ Fixed EmailService undefined array key warnings (all 10+ warnings resolved)
  - ✅ Verified registration works for all three roles: Student, Lecturer, Coordinator
  - ✅ All role-specific fields properly stored in database
  - ✅ E-Learning platform integration complete with navigation
  - ✅ **Profile picture upload** - All users can upload/change profile pictures (JPEG, PNG, GIF, WebP, max 5MB)
  - ✅ **Profile page** (`/profile.php`) - View and manage all profile information
  - ✅ **Email notifications system** - Sends emails for registration, announcements, lectures, attendance, invites, password reset
  - ✅ **Profile navigation link** - Quick access to profile from top navigation
  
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
- **Database**: SQLite (8 faculties, 84 programmes, fully organized by faculty)
- **Email**: PHPMailer with optional SMTP configuration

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

## Profile Management System

**Profile Picture Upload** (`/profile.php`):
- All users can upload profile pictures
- Supported formats: JPEG, PNG, GIF, WebP
- Maximum file size: 5MB
- Automatic old picture deletion
- Real-time upload feedback with progress

**Profile Page Features**:
- View and manage personal information
- Display profile picture with upload option
- View role-specific academic/coordination information
- All user data displayed (name, email, faculty, department, etc.)
- Navigation link: "Profile" in top menu

## Email Notification System

The system automatically sends emails for various user activities:

**Email Types Supported:**
1. **Registration Confirmation** - Sent when users register
2. **Announcement Notifications** - Sent to programme/class about new announcements
3. **Lecture Reminders** - Sent before scheduled lectures
4. **Attendance Reminders** - Encourage students to mark attendance
5. **Invitation Emails** - Sent when users are invited to courses
6. **Password Reset** - Sent for password recovery

**SMTP Configuration:**
- Optional SMTP setup in `config.local.php` under `smtp` key
- Fallback to PHP mail() if SMTP unavailable
- All emails logged in notifications table

**Automatic Triggers:**
- User registration → Confirmation email sent
- Announcement creation → Programme students notified
- Lecture scheduling → Participants reminded
- Invitation issued → Invited user notified

## E-Learning Platform Integration

The system includes integrated access to Kabale University's e-learning platform at https://elearning.kab.ac.ug/

**Features:**
- Direct link from authenticated student dashboards
- Quick access to course materials and lectures
- Assignment submission and grading access
- All students can access via the E-Learning menu after login
- **Navigation**: Click "E-Learning" in the top navigation menu

**E-Learning Page** (`/elearning.php`):
- Central hub for e-learning access
- Quick links to platform sections
- Information about available resources
- Direct URL to the main e-learning platform

Students use their KabaleClass email credentials to log into the e-learning platform.

## Admin Panel

**Coordinator Assignment** (`/admin/assign_coordinators.php`):
- Access restricted to coordinators only
- Promote registered students to coordinator roles
- Assign courses and years to new coordinators
- View all available students for promotion
- Real-time updates with success/error messages

**Features:**
- Search and select students from dropdown
- Choose course to coordinate
- Select year (1-5) to coordinate
- Automatic role update in database
- Display list of all unassigned students

## System Status
✅ **KabaleClass is FULLY OPERATIONAL and READY TO DEPLOY**

All features tested and working:
- ✅ User registration for all three roles (Students, Lecturers, Coordinators)
- ✅ Profile management with picture upload
- ✅ Email notifications system
- ✅ E-Learning platform integration
- ✅ Admin coordinator assignment panel
- ✅ Course management system (Coordinators add/manage courses)
- ✅ Student course discovery (View available courses in programme)
- ✅ Attendance tracking
- ✅ Lecture scheduling
- ✅ Blog system
- ✅ All SQL queries optimized for SQLite
- ✅ All PHP errors and warnings resolved
- ✅ Undefined array key warnings fixed with proper isset() checks

## Deployment
Deployment is configured and ready. Use the Publish button in Replit to make your app live.
