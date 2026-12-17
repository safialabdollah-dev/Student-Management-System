-- ==========================================
-- StudentHub - Database Structure
-- ==========================================

CREATE DATABASE IF NOT EXISTS studenthub_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE studenthub_db;

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    major VARCHAR(100) NOT NULL,
    academic_year TINYINT NOT NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

