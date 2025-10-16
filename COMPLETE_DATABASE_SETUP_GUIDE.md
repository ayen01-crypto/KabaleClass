# 🗄️ Complete Database Setup Guide for KabaleClass

## 🚨 **Current Issue: Missing PHP Extensions**

The database recreation is failing because the PDO MySQL driver is not enabled. Here's how to fix this and complete the database setup.

## 🔧 **Step 1: Fix PHP Extensions (XAMPP)**

### **For XAMPP Users:**

1. **Open PHP Configuration:**
   - Navigate to `C:\xampp\php\php.ini`
   - Open with a text editor (Notepad++ recommended)

2. **Enable Required Extensions:**
   Find these lines and remove the semicolon (;) at the beginning:
   ```ini
   ;extension=pdo_mysql
   ;extension=mysqli
   ```
   
   Change to:
   ```ini
   extension=pdo_mysql
   extension=mysqli
   ```

3. **Save and Restart:**
   - Save the php.ini file
   - Open XAMPP Control Panel
   - Stop Apache
   - Start Apache again

4. **Verify Extensions:**
   ```bash
   php -m | findstr pdo
   php -m | findstr mysqli
   ```

## 🗄️ **Step 2: Database Setup Options**

### **Option A: Automatic Recreation (Recommended)**

Once PHP extensions are fixed:

```bash
# 1. Recreate entire database
php recreate_database.php

# 2. Verify everything works
php verify_database.php
```

### **Option B: Manual Database Setup**

If automatic recreation fails:

1. **Open phpMyAdmin:**
   - Go to `http://localhost/phpmyadmin`

2. **Create Database:**
   ```sql
   CREATE DATABASE kabaleclass CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Run Basic Setup:**
   ```bash
   php seed.php
   ```

4. **Run Comprehensive Migration:**
   ```bash
   php run_comprehensive_migration.php
   ```

### **Option C: SQL File Import**

1. **Create SQL File:**
   ```bash
   php -r "
   require 'recreate_database.php';
   " > database_setup.sql
   ```

2. **Import via phpMyAdmin:**
   - Select `kabaleclass` database
   - Go to Import tab
   - Upload the SQL file

## 📋 **Step 3: Complete Setup Checklist**

- [ ] PHP extensions enabled (pdo_mysql, mysqli)
- [ ] MySQL running in XAMPP
- [ ] Database 'kabaleclass' created
- [ ] All tables created (15 tables)
- [ ] All courses inserted (70+ programs)
- [ ] Blog categories created (8 categories)
- [ ] Default coordinator account created
- [ ] Upload directories created
- [ ] Foreign key constraints established
- [ ] Performance indexes created

## 🎯 **Step 4: Verification**

Run the verification script:
```bash
php verify_database.php
```

Expected output:
```
✓ All tables created successfully
✓ 12 tables verified
✓ 70+ courses loaded
✓ 8 blog categories
✓ Foreign key constraints established
✓ Performance indexes created
✓ Default coordinator account ready
✓ Upload directories configured
```

## 🚀 **Step 5: Test Registration**

1. **Use Fallback Registration:**
   - Visit: `http://localhost/Kabale%20Class/register_simple.php`
   - This works even if database isn't fully set up

2. **Test Full Registration:**
   - Visit: `http://localhost/Kabale%20Class/register.php`
   - Should show all courses in dropdown
   - Should allow account creation

## 🛠️ **Troubleshooting**

### **Issue 1: "Could not find driver"**
**Solution:** Enable PHP extensions as described in Step 1

### **Issue 2: "Access denied for user"**
**Solution:** 
- Check MySQL is running
- Verify username/password in config.php
- Ensure user has proper permissions

### **Issue 3: "Unknown database"**
**Solution:**
- Create database manually in phpMyAdmin
- Or run: `CREATE DATABASE kabaleclass;`

### **Issue 4: "Table doesn't exist"**
**Solution:**
- Run the recreation script: `php recreate_database.php`
- Or run migrations: `php run_comprehensive_migration.php`

## 📊 **Database Structure Overview**

### **Core Tables:**
- `users` - User accounts with enhanced fields
- `courses` - All Kabale University programs
- `course_enrollments` - Student-course relationships
- `lectures` - Scheduled lectures
- `attendance` - Attendance records
- `invites` - Course invitation system
- `announcements` - University announcements
- `notifications` - Email notifications

### **Blog System Tables:**
- `blog_categories` - Post categories
- `blogs` - Blog posts with images
- `blog_category_assignments` - Post-category relationships
- `blog_comments` - User comments

### **Enhanced Features:**
- **Foreign Key Constraints** - Data integrity
- **Performance Indexes** - Fast queries
- **UTF8MB4 Encoding** - Full Unicode support
- **Cascade Deletes** - Automatic cleanup

## 🎓 **What You Get After Setup**

1. **Complete Course Catalog:**
   - All 9 faculties represented
   - 70+ undergraduate and postgraduate programs
   - Proper course codes and names

2. **Enhanced User Management:**
   - Role-based registration (Student/Lecturer/Coordinator)
   - Faculty and department specification
   - Course unit handling for lecturers

3. **Blog System:**
   - Image and text posting
   - Category organization
   - Comment system
   - User engagement

4. **Professional Features:**
   - Attendance tracking
   - Course management
   - Announcement system
   - Invitation system

## 🆘 **Emergency Fallback**

If nothing works:

1. **Use Simple Registration:**
   - `register_simple.php` works without full database setup
   - Has built-in course list
   - Handles missing database gracefully

2. **Basic Database:**
   - Run only `php seed.php` for minimal setup
   - Upgrade later when issues are resolved

## ✅ **Success Indicators**

You'll know everything is working when:
- ✅ `php verify_database.php` shows all green checkmarks
- ✅ Registration form loads with course dropdown populated
- ✅ Can create accounts successfully
- ✅ Users can login and access dashboard
- ✅ Blog system works with image uploads
- ✅ All features function without errors

---

**🎓 Once completed, your KabaleClass system will have a fully functional, comprehensive database with all features working perfectly! ✨**
