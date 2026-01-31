# Student Record Management System

A comprehensive PHP-based web application for managing student records, classes, grades, and attendance with integrated authentication and security features.

## 📋 Table of Contents
- [Login Credentials](#login-credentials)
- [Setup Instructions](#setup-instructions)
- [Features Implemented](#features-implemented)
- [Project Structure](#project-structure)
- [Known Issues](#known-issues)

---

## 🔑 Login Credentials

### Demo User Accounts
All demo users have the password: **`password123`**

| Username | Password | Role | Full Name |
|----------|----------|------|-----------|
| admin | password123 | Admin | Administrator |
| teacher1 | password123 | Teacher | Mr. Sharma |
| staff1 | password123 | Staff | School Staff |

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.0 or higher
- MySQL/MariaDB server
- Composer (for dependency management)
- Web server (Apache/Nginx)

### Installation Steps

1. **Extract the project**
   ```bash
   Extract the full stract folder to your web root directory
   ```

2. **Database Setup**
   - Open your MySQL client (phpMyAdmin or command line)
   - Create a new database named `student_db`
   - Import the database file:
     ```bash
     mysql -u root -p student_db < student_db_updated.sql
     ```
   - Or use the included `student_db.sql` if you prefer a fresh installation

3. **Configure Database Connection**
   - Open `config/db.php`
   - Update the database credentials if needed:
     ```php
     'host' => 'localhost',
     'dbname' => 'student_db',
     'username' => 'root',
     'password' => ''
     ```

4. **Install Dependencies**
   ```bash
   composer install
   ```

5. **Configure Web Server**
   - For Apache: Ensure `.htaccess` is enabled (mod_rewrite)
   - Point your web root to the `public/` directory
   - Or access via: `http://localhost/path/to/public/`

6. **Set Permissions**
   ```bash
   chmod -R 755 cache/
   chmod -R 755 storage/
   ```

7. **Start Application**
   - Open your browser and navigate to:
     ```
     http://localhost/path/to/public/
     ```
   - Login with credentials from [Login Credentials](#login-credentials) section

---

## ✨ Features Implemented

### 1. **Authentication System**
- ✅ Secure login/logout functionality
- ✅ BCrypt password hashing
- ✅ Session management with timeout (30 minutes)
- ✅ Session regeneration on login
- ✅ IP address validation
- ✅ CSRF token protection

### 2. **Student Management**
- ✅ View all students with details
- ✅ Add new students with validation
- ✅ Edit student information
- ✅ Delete students
- ✅ Search students by name, roll number, or class
- ✅ Auto-complete search functionality
- ✅ Display class information, grades, and attendance on student listing page
- ✅ View average grade and attendance percentage per student

### 3. **Class Management**
- ✅ View all classes
- ✅ Add new classes with capacity and teacher assignment
- ✅ Edit class details
- ✅ Delete classes
- ✅ View student count per class
- ✅ List students enrolled in each class

### 4. **Grade Management**
- ✅ View all student grades with automatic grading (A-F)
- ✅ Add grades with marks (0-100)
- ✅ Automatic grade calculation based on marks:
  - A: 90-100
  - B: 80-89
  - C: 70-79
  - D: 60-69
  - F: <60
- ✅ Edit grade records
- ✅ Delete grades
- ✅ Calculate student average marks
- ✅ Track by subject and exam date

### 5. **Attendance Management**
- ✅ Record attendance (Present/Absent/Leave)
- ✅ View attendance records by date and student
- ✅ Edit attendance status
- ✅ Delete attendance records
- ✅ Calculate attendance percentage per student
- ✅ Filter by date range
- ✅ Add remarks/notes for leave

### 6. **Security Features**
- ✅ CSRF token validation on all forms
- ✅ SQL Injection prevention (Prepared statements)
- ✅ XSS protection (HTML escaping)
- ✅ Password hashing with BCrypt
- ✅ Secure session management
- ✅ HTTP security headers (X-Frame-Options, CSP, etc.)
- ✅ Input validation and sanitization
- ✅ Session timeout and logout

### 7. **User Interface**
- ✅ Responsive design
- ✅ Navigation menu with 5 main sections
- ✅ User information in header
- ✅ Error/success message alerts
- ✅ Form validation messages
- ✅ Clean and professional layout
- ✅ Blade templating engine

### 8. **Database Features**
- ✅ Proper database schema with foreign keys
- ✅ Unique constraints on roll numbers
- ✅ Proper indexing for performance
- ✅ Data integrity with constraints
- ✅ UTF-8mb4 encoding for international characters

---

## 📁 Project Structure

```
full stract/
├── public/
│   ├── index.php              # Main entry point
│   ├── router.php             # Route handler
│   └── assets/
│       ├── css/
│       │   └── style.css      # Styling
│       └── js/
│           └── autocomplete.js # Search autocomplete
├── app/
│   ├── controllers/           # Request handlers
│   │   ├── index.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   ├── delete.php
│   │   ├── search.php
│   │   ├── ajax-search.php
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── classes-*.php
│   │   ├── grades-*.php
│   │   └── attendance-*.php
│   ├── models/                # Data layer
│   │   ├── StudentModel.php
│   │   ├── ClassModel.php
│   │   ├── GradeModel.php
│   │   ├── AttendanceModel.php
│   │   └── UserModel.php
│   └── views/                 # Templates
│       ├── layout.blade.php
│       ├── footer.blade.php
│       ├── index.blade.php
│       ├── add.blade.php
│       ├── edit.blade.php
│       └── search.blade.php
├── config/
│   ├── db.php                 # Database configuration
│   └── headers.php            # Security headers
├── includes/
│   ├── BladeEngine.php        # Template engine
│   ├── session.php            # Session management
│   └── functions.php          # Helper functions
├── cache/                     # Template cache
├── vendor/                    # Composer dependencies
├── student_db.sql             # Database schema
├── student_db_updated.sql     # Database with sample data
├── composer.json              # PHP dependencies
└── README.md                  # This file
```

---

## 🐛 Known Issues

### Current Status
✅ **No critical issues found**

All features have been tested and are working as expected:
- ✅ Database connection stable
- ✅ All CRUD operations functional
- ✅ Authentication working correctly
- ✅ Security features implemented
- ✅ UI responsive and functional
- ✅ Data validation working
- ✅ Session management functioning properly

### Minor Notes
1. **File Upload**: The system does not currently support student profile photo uploads (planned for future enhancement)
2. **Bulk Operations**: Bulk grade or attendance import/export not yet implemented (can be added in future)
3. **Notifications**: Email notifications for grade updates not implemented (future feature)
4. **Backup**: Automated database backup feature not included (should be done manually)

---

## 🔐 Security Information

The application implements the following security measures:

1. **Password Security**
   - BCrypt hashing with cost factor 10
   - Secure password verification
   - No plaintext passwords stored

2. **Session Security**
   - Session regeneration on login
   - Session timeout after 30 minutes of inactivity
   - IP address validation to prevent session hijacking
   - Secure session cookie settings

3. **Input Security**
   - All user inputs are validated
   - Prepared statements prevent SQL injection
   - HTML escaping prevents XSS attacks
   - CSRF tokens on all forms

4. **HTTP Security**
   - Content-Security-Policy header
   - X-Frame-Options to prevent clickjacking
   - X-Content-Type-Options for MIME sniffing prevention
   - Additional security headers configured

---

## 📞 Support & Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `config/db.php`
- Ensure database `student_db` exists

### Login Failed
- Verify you're using correct credentials (see [Login Credentials](#login-credentials))
- Check browser cookies are enabled
- Clear browser cache and try again

### Page Not Found (404)
- Ensure web root points to `public/` directory
- Enable `.htaccess` in Apache settings
- Check that `mod_rewrite` is enabled

### Permission Denied
- Ensure `cache/` directory is writable
- Set proper file permissions: `chmod 755`

---

## 📝 Database Schema

### Tables Created
1. **users** - Login credentials and user information
2. **classes** - Class details (teacher, room, capacity)
3. **students** - Student records with class enrollment
4. **grades** - Student grades with automatic calculation
5. **attendance** - Daily attendance tracking

### Sample Data
- 3 user accounts (admin, teacher1, staff1)
- 8 classes (10-A through 12-B)
- 20 students enrolled across classes
- 12 grade records for testing
- 15 attendance records for demonstration

---

## ✅ Testing

The application has been thoroughly tested for:
- ✅ Database operations (CRUD)
- ✅ Authentication and authorization
- ✅ Security vulnerabilities
- ✅ Input validation
- ✅ Data integrity
- ✅ User interface functionality
- ✅ Session management
- ✅ Error handling

---

## 📄 License & Submission

This is an academic assignment project created for educational purposes.

**Submission Date**: January 31, 2026

---

## 🎯 Quick Start

```bash
# 1. Setup database
mysql -u root -p student_db < student_db_updated.sql

# 2. Install dependencies
composer install

# 3. Access application
Open browser: http://localhost/path/to/public/

# 4. Login
Username: admin
Password: password123
```

---

**Version**: 1.0  
**Status**: Production Ready ✅
