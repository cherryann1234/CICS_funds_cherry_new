-- Create Database
CREATE DATABASE IF NOT EXISTS cics_funds_db;
USE cics_funds_db;

-- Admin/Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'officer', 'adviser', 'student') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Collections Table (Module 3)
CREATE TABLE IF NOT EXISTS collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contributor_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    date DATE NOT NULL,
    description TEXT,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recorded_by) REFERENCES users(id)
);

-- Disbursements Table (Module 4)
CREATE TABLE IF NOT EXISTS disbursements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_description VARCHAR(200) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    date DATE NOT NULL,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recorded_by) REFERENCES users(id)
);

-- Backups Table (Module 6)
CREATE TABLE IF NOT EXISTS backups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    backup_file VARCHAR(255) NOT NULL,
    backup_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    performed_by INT,
    FOREIGN KEY (performed_by) REFERENCES users(id)
);

-- Insert default admin account (password: admin123)
INSERT INTO users (full_name, username, password, role) 
VALUES ('Admin User', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample data for testing
INSERT INTO collections (contributor_name, amount, date, description, recorded_by) VALUES
('Juan Dela Cruz', 500.00, '2024-11-01', 'Monthly contribution', 1),
('Maria Santos', 500.00, '2024-11-01', 'Monthly contribution', 1),
('Pedro Reyes', 500.00, '2024-11-05', 'Monthly contribution', 1),
('Anna Garcia', 500.00, '2024-11-08', 'Monthly contribution', 1),
('Carlos Mendoza', 500.00, '2024-11-10', 'Monthly contribution', 1);

INSERT INTO disbursements (expense_description, amount, date, recorded_by) VALUES
('IT Week supplies and materials', 800.00, '2024-11-10', 1),
('Printing and documentation', 350.00, '2024-11-12', 1),
('Event venue rental', 1200.00, '2024-11-15', 1),
('Food and refreshments', 450.00, '2024-11-18', 1);