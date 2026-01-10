-- Create database
CREATE DATABASE IF NOT EXISTS attendance;

-- Use the database
USE attendance;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT IGNORE INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
-- Password is hashed for 'password'

('EMP002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
-- Password is hashed for 'password'

('EMP001', '$2y$10$JKbOwx2z6zN3RLju5Y.YK.Iq7QfN9dR5hLBVKv/48J1y.JsRc2bSm', 'user'),
-- Password is hashed for 'edmin123'

('EMP003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
-- Password is hashed for 'password'



-- Create employees table
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NULL,
    phone VARCHAR(15),
    department VARCHAR(50) NULL,
    hourly_rate DECIMAL(10,2) NOT NULL,
    hire_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert dummy data (three records)
INSERT IGNORE INTO employees (emp_code, name, email, phone, department, hourly_rate, hire_date) VALUES
('EMP001', 'John Doe', 'john.doe@example.com', '123-456-7890', 'IT', 100.00, '2023-01-15'),
('EMP002', 'Jane Smith', 'jane.smith@example.com', '987-654-3210', 'HR', 120.00, '2022-05-20'),
('EMP003', 'Bob Johnson', 'bob.johnson@example.com', '555-123-4567', 'Finance', 150.00, '2023-03-10');

-- Add user_id column to employees table
ALTER TABLE employees ADD COLUMN user_id INT NULL AFTER id;
ALTER TABLE employees ADD CONSTRAINT fk_user_id FOREIGN KEY (user_id) REFERENCES users(id);

-- Update existing employees with user_id based on username = emp_code
UPDATE employees SET user_id = (SELECT id FROM users WHERE username = emp_code);

-- Create attendance table
CREATE TABLE IF NOT EXISTS attendance_emp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    date DATE NOT NULL,
    hours_worked DECIMAL(4,2) NOT NULL DEFAULT 0 COMMENT 'Hours worked in decimal format (e.g., 8.5 for 8 hours 30 minutes)',
    coming_time TIME NULL,
    going_time TIME NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_date (emp_id, date),
    FOREIGN KEY (emp_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- Create salary table
CREATE TABLE IF NOT EXISTS salary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    month_year VARCHAR(7) NOT NULL COMMENT 'Format: YYYY-MM',
    total_hours DECIMAL(6,2) NOT NULL DEFAULT 0,
    salary DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_emp_month (emp_id, month_year),
    FOREIGN KEY (emp_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- Add name column if it doesn't exist (for existing tables)
ALTER TABLE salary ADD COLUMN IF NOT EXISTS name VARCHAR(100) NOT NULL AFTER emp_id;

-- Insert dummy attendance data for December 2025 with different hours for each employee
INSERT IGNORE INTO attendance_emp (emp_id, date, hours_worked, coming_time, going_time) VALUES
-- John Doe (EMP001) - Total hours: 106
(1, '2025-12-01', 8, '09:00:00', '17:00:00'),
(1, '2025-12-02', 8, '09:00:00', '17:00:00'),
(1, '2025-12-03', 8, '09:00:00', '17:00:00'),
(1, '2025-12-04', 8, '09:00:00', '17:00:00'),
(1, '2025-12-05', 8, '09:00:00', '17:00:00'),
(1, '2025-12-06', 8, '09:00:00', '17:00:00'),
(1, '2025-12-07', 8, '09:00:00', '17:00:00'),
(1, '2025-12-08', 8, '09:00:00', '17:00:00'),
(1, '2025-12-09', 8, '09:00:00', '17:00:00'),
(1, '2025-12-10', 8, '09:00:00', '17:00:00'),
(1, '2025-12-11', 8, '09:00:00', '17:00:00'),
(1, '2025-12-12', 8, '09:00:00', '17:00:00'),
(1, '2025-12-13', 8, '09:00:00', '17:00:00'),
(1, '2025-12-14', 2, '09:00:00', '11:00:00'),

-- Jane Smith (EMP002) - Total hours: 100
(2, '2025-12-01', 8, '10:00:00', '18:00:00'),
(2, '2025-12-02', 8, '10:00:00', '18:00:00'),
(2, '2025-12-03', 8, '10:00:00', '18:00:00'),
(2, '2025-12-04', 8, '10:00:00', '18:00:00'),
(2, '2025-12-05', 8, '10:00:00', '18:00:00'),
(2, '2025-12-06', 8, '10:00:00', '18:00:00'),
(2, '2025-12-07', 8, '10:00:00', '18:00:00'),
(2, '2025-12-08', 8, '10:00:00', '18:00:00'),
(2, '2025-12-09', 8, '10:00:00', '18:00:00'),
(2, '2025-12-10', 8, '10:00:00', '18:00:00'),
(2, '2025-12-11', 8, '10:00:00', '18:00:00'),
(2, '2025-12-12', 8, '10:00:00', '18:00:00'),
(2, '2025-12-13', 4, '10:00:00', '14:00:00'),

-- Bob Johnson (EMP003) - Total hours: 97
(3, '2025-12-01', 8, '09:00:00', '17:00:00'),
(3, '2025-12-02', 8, '09:00:00', '17:00:00'),
(3, '2025-12-03', 8, '09:00:00', '17:00:00'),
(3, '2025-12-04', 8, '09:00:00', '17:00:00'),
(3, '2025-12-05', 8, '09:00:00', '17:00:00'),
(3, '2025-12-06', 8, '09:00:00', '17:00:00'),
(3, '2025-12-07', 8, '09:00:00', '17:00:00'),
(3, '2025-12-08', 8, '09:00:00', '17:00:00'),
(3, '2025-12-09', 8, '09:00:00', '17:00:00'),
(3, '2025-12-10', 8, '09:00:00', '17:00:00'),
(3, '2025-12-11', 8, '09:00:00', '17:00:00'),
(3, '2025-12-12', 8, '09:00:00', '17:00:00'),
(3, '2025-12-13', 1, '09:00:00', '10:00:00');

-- Insert dummy salary data for December 2025
INSERT IGNORE INTO salary (emp_id, name, month_year, total_hours, salary) VALUES
(1, 'John Doe', '2025-12', 106.00, 9093.00),
(2, 'Jane Smith', '2025-12', 100.00, 10325.00),
(3, 'Bob Johnson', '2025-12', 97.00, 14550.00);

-- Update existing salary records to populate names if missing
UPDATE salary s
JOIN employees e ON s.emp_id = e.id
SET s.name = e.name
WHERE s.name IS NULL OR s.name = '';


