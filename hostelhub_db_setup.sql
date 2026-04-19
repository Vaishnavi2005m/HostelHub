-- HostelHub Database Setup
-- Run this in phpMyAdmin

CREATE DATABASE IF NOT EXISTS hostelhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hostelhub;

-- Users table (students, wardens, admins)
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(120) NOT NULL,
    email    VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('student','warden','admin') NOT NULL DEFAULT 'student',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Rooms
CREATE TABLE IF NOT EXISTS rooms (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    capacity    INT NOT NULL DEFAULT 3,
    occupied    INT NOT NULL DEFAULT 0
);

-- Room assignments (which student is in which room)
CREATE TABLE IF NOT EXISTS room_assignments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    room_id    INT NOT NULL,
    assigned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student (student_id)
);

-- Leave requests
CREATE TABLE IF NOT EXISTS leave_requests (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    from_date  DATE NOT NULL,
    to_date    DATE NOT NULL,
    reason     TEXT NOT NULL,
    status     ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Complaints
CREATE TABLE IF NOT EXISTS complaints (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    student_id   INT NOT NULL,
    subject      VARCHAR(200) NOT NULL,
    description  TEXT NOT NULL,
    status       ENUM('Open','Resolved') DEFAULT 'Open',
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Fees
CREATE TABLE IF NOT EXISTS fees (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount     DECIMAL(10,2) NOT NULL,
    month      VARCHAR(10),
    status     ENUM('Paid','Unpaid') DEFAULT 'Paid',
    paid_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Default admin account
-- Email: admin@hostelhub.com | Password: Admin@123
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@hostelhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- NOTE: The hash above is for "password". Change it after first login!
-- To generate a correct hash in PHP: echo password_hash('Admin@123', PASSWORD_DEFAULT);

-- Sample rooms
INSERT INTO rooms (room_number, capacity, occupied) VALUES
('A-101', 3, 0), ('A-102', 2, 0), ('A-103', 4, 0),
('B-101', 3, 0), ('B-102', 2, 0), ('B-103', 3, 0);
