-- --------------------------------------------------------
-- Database: jobquest
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS jobquest;
USE jobquest;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Account (password = admin123)
INSERT INTO users (name, email, password, role, verified)
VALUES (
    'Admin User',
    'admin@jobquest.com',
    '$2y$10$YVx0QmPEU3TRvdv6QbADd.mHnS9n8uF.Yz3qKM/NdAMp7nN6cpGqK', 
    'admin',
    1
);

-- --------------------------------------------------------
-- Table: jobs
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    company VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT,
    posted_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Jobs
INSERT INTO jobs (title, company, location, description, posted_by)
VALUES
('Frontend Developer', 'Techify Solutions', 'Hyderabad', 'HTML, CSS, JS developer needed', 'admin@jobquest.com'),
('Data Analyst', 'InnovaTech', 'Bangalore', 'Excel, SQL, and PowerBI experience', 'admin@jobquest.com');

-- --------------------------------------------------------
-- Table: applications
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    applied_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
);
