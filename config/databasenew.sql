-- =============================================
-- phpMyAdmin mein jaao → SQL tab → ye paste karo → Go
-- URL: http://localhost/phpmyadmin
-- =============================================

CREATE DATABASE IF NOT EXISTS `oops_project_final` CHARACTER SET utf8mb4;

USE `oops_project_final`;

DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `students`;

-- Students Table
CREATE TABLE `students` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `course`     VARCHAR(100) NOT NULL,
    `grade`      ENUM('A','B','C','D','F') DEFAULT 'C',
    `fees_paid`  DECIMAL(10,2) DEFAULT 0.00,
    `total_fees` DECIMAL(10,2) DEFAULT 50000.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Payments Table
CREATE TABLE `payments` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `amount`     DECIMAL(10,2) NOT NULL,
    `method`     ENUM('upi','card','cash','netbanking') NOT NULL,
    `reference`  VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO `students` (`name`, `email`, `course`, `grade`, `fees_paid`, `total_fees`) VALUES
('Arjun Sharma',  'arjun@test.com',  'PHP + OOPS',      'A', 45000, 50000),
('Priya Patel',   'priya@test.com',  'Web Development', 'B', 30000, 50000),
('Rahul Verma',   'rahul@test.com',  'Full Stack',      'C', 15000, 60000);