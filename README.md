# Student Management System
React + PHP REST API + MySQL starter project.

## Requirements
XAMPP (Apache, MySQL, phpMyAdmin), PHP 8+, Node.js 18+.

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `database/student_management.sql` in phpMyAdmin.
3. Copy `backend` into `C:\xampp\htdocs\student-management-system\backend`.
4. Check MySQL credentials in `backend/config/database.php`.
5. In `frontend`, run `npm install`, copy `.env.example` to `.env`, then run `npm run dev`.
6. Open the Vite URL, usually http://localhost:5173.

Demo accounts (password: `password`):
- Admin: admin@school.test
- Student: student@school.test

This is an educational starter, not production-ready. Replace demo credentials and add HTTPS, CSRF protections, rate limiting and deployment hardening before real use.
