-- Course Feedback Portal – database script (MySQL / MariaDB)
-- Import in phpMyAdmin (Import tab) or: mysql -u root < database/schema.sql

DROP DATABASE IF EXISTS course_feedback;
CREATE DATABASE course_feedback CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_feedback;

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  code       VARCHAR(12)  NOT NULL UNIQUE,
  title      VARCHAR(150) NOT NULL,
  instructor VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Main resource (full CRUD)
CREATE TABLE feedback (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  course_id    INT NOT NULL,
  rating       TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment      TEXT NOT NULL,
  is_anonymous TINYINT(1) NOT NULL DEFAULT 0,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY one_per_course (user_id, course_id),
  CONSTRAINT fk_feedback_user   FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  CONSTRAINT fk_feedback_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Demo accounts (change or remove before any real use)
--   admin@example.com   / Admin123   (admin: sees all feedback, manages courses)
--   student@example.com / Student123 (student: manages own feedback)
INSERT INTO users (name, email, password_hash, role) VALUES
 ('Portal Admin', 'admin@example.com',   '$2y$12$.qhRgabPDI6h7Gyw4cl6me/slDK/yzbAu9eVGWCr5S1oFyEfuRbE.', 'admin'),
 ('Demo Student', 'student@example.com', '$2y$12$QzXYfa.EmO/3mLXbBtcO.OtheBRVtpLVlb019GP4nTHnky53a3KK6', 'student');

INSERT INTO courses (code, title, instructor) VALUES
 ('SENG 362', 'Web Engineering',              'Dr. Instructor A'),
 ('SENG 301', 'Software Requirements',        'Dr. Instructor B'),
 ('CS 210',   'Data Structures',              'Dr. Instructor C'),
 ('MATH 201', 'Discrete Mathematics',         'Dr. Instructor D');

INSERT INTO feedback (user_id, course_id, rating, comment, is_anonymous) VALUES
 (2, 1, 5, 'Very practical course, the labs on PHP and MySQL helped a lot.', 0),
 (2, 3, 4, 'Good explanations, but the assignments were a bit long.',      1);
