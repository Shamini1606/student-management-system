CREATE DATABASE IF NOT EXISTS student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) UNIQUE NOT NULL,password_hash VARCHAR(255) NOT NULL,role ENUM('admin','student') NOT NULL DEFAULT 'student');
CREATE TABLE students(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL UNIQUE,student_number VARCHAR(40) UNIQUE NOT NULL,full_name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL,course VARCHAR(120) NOT NULL,year_level VARCHAR(30) NOT NULL,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE attendance(id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,attendance_date DATE NOT NULL,status ENUM('Present','Absent','Late') NOT NULL,note VARCHAR(255),UNIQUE KEY student_day(student_id,attendance_date),FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE);
CREATE TABLE results(id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,subject VARCHAR(120) NOT NULL,exam_name VARCHAR(120) NOT NULL,marks DECIMAL(5,2) NOT NULL,grade VARCHAR(5) NOT NULL,exam_date DATE NOT NULL,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE);
-- Demo password: password (PHP password_hash compatible bcrypt hash)
INSERT INTO users(name,email,password_hash,role) VALUES
('System Administrator','admin@school.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Alex Student','student@school.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','student');
INSERT INTO students(user_id,student_number,full_name,email,course,year_level) VALUES(2,'STU-2026-001','Alex Student','student@school.test','Information Technology','Year 1');
INSERT INTO attendance(student_id,attendance_date,status,note) VALUES(1,CURDATE(),'Present','Demo record');
INSERT INTO results(student_id,subject,exam_name,marks,grade,exam_date) VALUES(1,'Web Development','Mid-term',86,'A','2026-06-15');
