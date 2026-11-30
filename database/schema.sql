-- ============================================================================
-- GIU Cloud Computing Project (Spring 2025)
-- Database Schema: university_db (Amazon RDS for MySQL 8.0)
-- RDS Instance Identifier: dbz (db.t4g.micro, eu-north-1a)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS university_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE university_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Courses Table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT NOT NULL AUTO_INCREMENT,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(255) NOT NULL,
    course_description TEXT DEFAULT NULL,
    instructor_name VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (course_id),
    UNIQUE KEY course_code (course_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE NOT NULL,
    PRIMARY KEY (enrollment_id),
    KEY user_id (user_id),
    KEY course_id (course_id),
    CONSTRAINT fk_enrollments_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_enrollments_course FOREIGN KEY (course_id) REFERENCES courses (course_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data (from Project Report Screenshots)
INSERT IGNORE INTO users (id, name, email) VALUES
(1, 'omar samer mostafa', '3omar777009@gmail.com'),
(2, 'eyad ahmed', 'eyadahmed115935@gmail.com'),
(3, 'bahaa ahmed', 'bahaa.ahmed@student.giu-uni.de'),
(4, 'test', 'tes@gmail.com');

INSERT IGNORE INTO courses (course_id, course_code, course_name, course_description, instructor_name) VALUES
(1, '61651', 'cloud computing', 'a course teached by doctor john zaky and is about the delivery of computing services—including servers, storage, databases, networking, software, analytics, and intelligence—over the internet', 'TA sara hatem');
