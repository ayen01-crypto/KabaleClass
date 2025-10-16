# Course Management Features - KabaleClass

## 🎓 New Features Added

### 1. Enhanced User Registration
- **Students** can now specify their course of study and year during registration
- **Coordinators** can specify which course and year they will coordinate
- **Lecturers** can be assigned to specific courses
- Dynamic form fields that show/hide based on selected role

### 2. Comprehensive Course Catalog
Added all major courses from Kabale University including:

#### Faculty of Computing, Library and Information Science
- Bachelor of Computer Science (CS101-CS602)
- Bachelor of Information Technology (IT101-IT602)
- Bachelor of Library and Information Science (LIS101-LIS602)

#### Faculty of Business and Management Sciences
- Bachelor of Business Administration (BBA101-BBA602)
- Bachelor of Commerce (COM101-COM602)

#### Faculty of Education
- Bachelor of Education Primary (EDU101-EDU602)

#### Faculty of Agriculture and Environmental Sciences
- Bachelor of Agriculture (AGR101-AGR602)
- Bachelor of Environmental Science (ENV101-ENV602)

#### Faculty of Science
- Bachelor of Science in Mathematics (MTH101-MTH602)
- Bachelor of Science in Physics (PHY101-PHY602)
- Bachelor of Science in Chemistry (CHE101-CHE602)

#### Faculty of Arts and Social Sciences
- Bachelor of Arts in Social Work (SWK101-SWK602)
- Bachelor of Arts in Development Studies (DEV101-DEV602)

#### Faculty of Health Sciences
- Bachelor of Nursing (NUR101-NUR602)
- Bachelor of Public Health (PH101-PH602)

### 3. Coordinator Course Management
- **Full Control**: Coordinators have complete control over their assigned course and year
- **Student Management**: Add/remove students from their course
- **Lecturer Overview**: View all lecturers assigned to their course
- **Course Information**: Detailed view of course details and enrollment statistics

### 4. Enhanced Dashboard
- **Course Information Display**: Shows user's course and year information
- **Role-based Navigation**: Different options based on user role and course assignment
- **Course Management Link**: Direct access to course management for coordinators

## 🚀 Installation Instructions

### 1. Run Database Migration
```bash
php run_migration.php
```

This will:
- Add new columns to the `users` table for course and year information
- Insert all Kabale University courses into the database
- Create necessary indexes for better performance

### 2. Database Schema Changes

#### New Columns in `users` table:
- `course_id` - Foreign key to courses table (for students/lecturers)
- `year_of_study` - Year of study (1-6) for students
- `coordinator_course_id` - Course being coordinated
- `coordinator_year` - Year being coordinated (1-6)

#### New Indexes:
- `idx_users_course` - For faster course-based queries
- `idx_users_coordinator_course` - For coordinator queries
- `idx_users_year` - For year-based filtering
- `idx_courses_code` - For course code searches
- `idx_courses_name` - For course name searches

## 📋 Usage Guide

### For Students
1. **Registration**: Select your course and year of study
2. **Auto-enrollment**: Automatically enrolled in your selected course
3. **Dashboard**: View your course information and access course-specific features

### For Lecturers
1. **Registration**: Can be assigned to specific courses
2. **Course Access**: View and manage their assigned courses
3. **Student Interaction**: Access to students in their courses

### For Coordinators
1. **Registration**: Select course and year to coordinate
2. **Course Management**: Full control over assigned course
3. **Student Management**: Add/remove students from their course
4. **Lecturer Overview**: View all lecturers in their course
5. **Administrative Control**: Manage all aspects of their assigned course and year

## 🔧 Technical Details

### File Changes
- `register.php` - Enhanced with course/year selection
- `dashboard.php` - Added course information display
- `coordinator/course_management.php` - New coordinator management page
- `sql/migrations/20250115_enhance_course_management.sql` - Database migration
- `run_migration.php` - Migration execution script

### Database Relationships
- Users can be enrolled in courses via `course_enrollments` table
- Coordinators control specific courses and years
- Students are automatically enrolled in their selected course
- Lecturers are assigned to specific courses

### Security Features
- Email validation (only @kab.ac.ug emails allowed)
- Role-based access control
- Course-specific permissions for coordinators
- Secure enrollment management

## 🎯 Benefits

1. **Better Organization**: Clear course and year structure
2. **Coordinator Control**: Full administrative control over assigned courses
3. **Student Management**: Easy enrollment and course management
4. **University Integration**: Complete course catalog from Kabale University
5. **Scalability**: Easy to add new courses and manage large student populations

## 🔄 Future Enhancements

- Course prerequisites and dependencies
- Semester-based course management
- Advanced reporting and analytics
- Integration with university systems
- Mobile app support
- Real-time notifications

## 📞 Support

For technical support or questions about the new features, please contact the development team or refer to the main README.md file.
