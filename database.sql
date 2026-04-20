-- ==============================================================================
-- Shree Bhanu School Database SQL Script
-- This file creates all necessary tables for the school management system
-- 
-- To use this file:
-- 1. Open phpMyAdmin in your browser
-- 2. Click on "SQL" tab
-- 3. Copy and paste this entire content
-- 4. Click "Go" button to execute
-- ==============================================================================

-- ==============================================================================
-- CREATE DATABASE
-- ==============================================================================
-- Creates the main database if it doesn't already exist
-- IF NOT EXISTS prevents errors if database already exists
CREATE DATABASE IF NOT EXISTS `school_db`;

-- ==============================================================================
-- SELECT THE DATABASE TO USE
-- ==============================================================================
-- All subsequent CREATE TABLE commands will operate on this database
USE `school_db`;

-- ==============================================================================
-- TABLE: ADMINS
-- Purpose: Store administrator login credentials
-- ==============================================================================
CREATE TABLE `admins` (
  -- Admin unique identifier (auto-incremented primary key)
  `id` int(11) NOT NULL AUTO_INCREMENT,
  
  -- Administrator username (unique, used for login)
  `username` varchar(255) NOT NULL,
  
  -- Administrator password (encrypted using bcrypt)
  `password` varchar(255) NOT NULL,
  
  -- Primary key constraint - ensures id is unique
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================================
-- TABLE: STUDENTS
-- Purpose: Store student information and enrollment details
-- ==============================================================================
CREATE TABLE `students` (
  -- Student unique identifier (auto-incremented primary key)
  `id` int(11) NOT NULL AUTO_INCREMENT,
  
  -- Full name of student
  `name` varchar(255) NOT NULL,
  
  -- Student email address
  `email` varchar(255) NOT NULL,
  
  -- Student phone number (or parent's phone)
  `phone` varchar(255) NOT NULL,
  
  -- Student residential address
  `address` text NOT NULL,
  
  -- Class/Grade (e.g., 6, 7, 8, 9, 10)
  `class` varchar(255) NOT NULL,
  
  -- Section/Division (e.g., A, B, C, D)
  `section` varchar(255) NOT NULL,
  
  -- Student roll number (unique within a class-section)
  `roll_number` int(11) NOT NULL,
  
  -- Date when student was admitted to school
  `admission_date` date NOT NULL,
  
  -- Primary key constraint
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================================
-- TABLE: ADMISSIONS
-- Purpose: Store student admission applications
-- ==============================================================================
CREATE TABLE `admissions` (
  -- Admission record unique identifier (auto-incremented primary key)
  `id` int(11) NOT NULL AUTO_INCREMENT,
  
  -- Name of student applying for admission
  `student_name` varchar(255) NOT NULL,
  
  -- Name of parent/guardian
  `parent_name` varchar(255) NOT NULL,
  
  -- Parent/guardian phone number
  `parent_phone` varchar(255) NOT NULL,
  
  -- Previous school name (optional - if transferred student)
  `previous_school` varchar(255) DEFAULT NULL,
  
  -- Status of admission application
  -- Possible values: 'pending', 'approved', 'rejected'
  -- Default is 'pending' when new application is submitted
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  
  -- Date and time when application was submitted
  -- Automatically set to current date/time when record is created
  `admission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  
  -- Primary key constraint
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================================
-- TABLE: RESULTS
-- Purpose: Store student exam results and grades
-- ==============================================================================
CREATE TABLE `results` (
  -- Result record unique identifier (auto-incremented primary key)
  `id` int(11) NOT NULL AUTO_INCREMENT,
  
  -- Reference to student (foreign key linking to students.id)
  `student_id` int(11) NOT NULL,
  
  -- Class/Grade of student at time of exam
  `class` varchar(255) NOT NULL,
  
  -- Subject name (e.g., Math, English, Science)
  `subject` varchar(255) NOT NULL,
  
  -- Marks obtained by student (0-100)
  `marks` int(11) NOT NULL,
  
  -- Grade assigned (A+, A, B+, B, C+, C, D, F)
  `grade` varchar(255) NOT NULL,
  
  -- Date when exam was conducted
  `exam_date` date NOT NULL,
  
  -- Primary key constraint
  PRIMARY KEY (`id`),
  
  -- Index on student_id for faster searches
  KEY `student_id` (`student_id`),
  
  -- Foreign Key constraint - links to students table
  -- ON DELETE CASCADE: if student is deleted, their results are also deleted
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================================
-- INSERT DEFAULT ADMIN ACCOUNT
-- ==============================================================================
-- This inserts a default administrator account for initial login
-- Username: admin
-- Password: admin123 (encrypted with bcrypt)
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$EG.Y61b5/1yLpIZ4S333a.96.UPCLq2/v3oF.lCROW.j1qg3pvyS.');
