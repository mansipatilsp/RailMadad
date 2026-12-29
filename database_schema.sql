-- Database Schema for Enhancing RailMadad with AI-Powered Complaint Management
-- Database Name: finaldatabase

CREATE DATABASE IF NOT EXISTS finaldatabase;
USE finaldatabase;

-- 1. Table for grievances
CREATE TABLE IF NOT EXISTS grievancetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mobile_no VARCHAR(15) NOT NULL,
    journey_details VARCHAR(50) DEFAULT 'PNR',
    pnr_no VARCHAR(20) NOT NULL,
    type_of_complaint VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) DEFAULT '',
    description TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'In Progress', 'Resolved') DEFAULT 'Pending',
    rating INT DEFAULT NULL,
    feedback TEXT DEFAULT NULL
);

-- 2. Table for registered users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    mobile_no VARCHAR(15) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table for signups
CREATE TABLE IF NOT EXISTS signuptable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile_number VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    otp VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Table for Admin Credentials
CREATE TABLE IF NOT EXISTS admin_credentials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Default admin user
INSERT IGNORE INTO admin_credentials (username, password) VALUES ('admin', 'admin123');
