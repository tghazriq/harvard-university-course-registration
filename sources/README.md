# Harvard University Course Registration System

A PHP/MySQL web application for students to register, login, and enroll in courses. It handles user authentication via sessions and stores data securely with PDO method.

## Features
- Student registration (full name, matriculation number, class).
- Secure login/logout with PHP sessions.
- Course selection and enrollment tracking.
- Responsive design using Bootstrap.
- Chart of students registering using Chart.js.
- MySQL as a database.

## Setup Instructions
1. Install XAMPP and start Apache/MySQL.
2. Create database `coursereg_db` in phpMyAdmin; import `coursereg_db.sql`.
3. Update `db.php` with your DB credentials (host: localhost, user: root, pass: empty).
4. Place files in `htdocs/yourfolder` and visit `http://localhost/yourfolder/index.php`.

## Test Register/Login
- Register new: Use form at `/register.php` (matric no. as unique ID).
- After creating account, use the same credentials to log in.
- After login, enroll in courses and view dashboard, add profile pictures.

## Technologies Used
- Backend: PHP 8+, MySQL with PDO.
- Frontend: HTML, CSS, Bootstrap 5, JavaScript, Chart.js.
- Local dev: XAMPP.

## Live Demo & Repo
- **Source Code**: [github.com/yourusername/course-registration-system]
- **Static Preview**: [yourusername.github.io/course-registration-system] (screenshots only; PHP needs server).
- Full PHP demo: Deploy to InfinityFree.net (free hosting).

## Known Limitations
GitHub Pages doesn't support PHP/MySQL; use local XAMPP for full testing.
