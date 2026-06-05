-- Hospital Inventory System Database Schema

CREATE DATABASE IF NOT EXISTS hospital_inventory;
USE hospital_inventory;

-- 1. Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'store_manager', 'viewer') DEFAULT 'viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Departments table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT
);

-- 3. Items table
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(200) NOT NULL,
    barcode VARCHAR(100),
    category VARCHAR(100),
    department_id INT,
    quantity INT DEFAULT 0,
    unit VARCHAR(20) DEFAULT 'piece',
    reorder_level INT DEFAULT 10,
    expiry_date DATE,
    supplier VARCHAR(200),
    location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- 4. Transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    transaction_type ENUM('in', 'out') NOT NULL,
    quantity INT NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    note TEXT,
    user_id INT,
    department_issued_to INT,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (department_issued_to) REFERENCES departments(id) ON DELETE SET NULL
);

-- Default data
INSERT IGNORE INTO users (username, password, full_name, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');
-- Note: password is 'password' hashed.

INSERT IGNORE INTO departments (department_name, description) VALUES
('Pharmacy', 'All medicines and drugs'),
('Surgical', 'Surgical instruments and supplies'),
('Laboratory', 'Lab reagents and consumables'),
('General Stores', 'General hospital supplies');
