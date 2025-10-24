-- ================================================
-- Database Portfolio 3D Web Application
-- ================================================
-- Created: 2025
-- Description: Database struktur untuk Portfolio 3D dengan fitur admin CRUD

-- Create Database
CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio;

-- ================================================
-- Table: user (Admin Users)
-- ================================================
CREATE TABLE IF NOT EXISTS user (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user
-- Username: admin
-- Password: admin123 (hashed with password_hash())
INSERT INTO user (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@portfolio.com');

-- Note: To create a new password hash, use PHP:
-- echo password_hash('your_password', PASSWORD_DEFAULT);

-- ================================================
-- Table: profile (User Profile Information)
-- ================================================
CREATE TABLE IF NOT EXISTS profile (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT 'default-profile.jpg',
    skills TEXT,
    phone VARCHAR(20),
    location VARCHAR(100),
    social_media JSON,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default profile data
INSERT INTO profile (nama, deskripsi, foto) VALUES 
('Your Name', 'Full Stack Developer & 3D Enthusiast. Passionate about creating interactive web experiences with Three.js and modern web technologies.', 'default-profile.jpg');

-- ================================================
-- Table: project (Portfolio Projects)
-- ================================================
CREATE TABLE IF NOT EXISTS project (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'default-project.jpg',
    link VARCHAR(255),
    teknologi JSON,
    kategori VARCHAR(50),
    status ENUM('active', 'archived') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample projects
INSERT INTO project (judul, deskripsi, gambar, link, kategori) VALUES 
('3D Portfolio Website', 'Interactive 3D portfolio built with Three.js featuring animated models and smooth transitions.', 'default-project.jpg', 'https://example.com/project1', 'Web Development'),
('E-Commerce Platform', 'Full-featured online store with payment integration, inventory management, and responsive design.', 'default-project.jpg', 'https://example.com/project2', 'Web Development'),
('Mobile App Design', 'Modern mobile application UI/UX design with focus on user experience and visual appeal.', 'default-project.jpg', 'https://example.com/project3', 'UI/UX Design');

-- ================================================
-- Table: contact_messages (Contact Form Submissions)
-- ================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================
-- Table: settings (Website Settings - Optional)
-- ================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, description) VALUES 
('site_title', '3D Portfolio', 'Website title'),
('site_description', 'Interactive 3D Portfolio Website', 'Website description'),
('maintenance_mode', '0', 'Enable/disable maintenance mode'),
('contact_email', 'admin@portfolio.com', 'Contact email address');

-- ================================================
-- Table: skills (Skills for Profile - Optional)
-- ================================================
CREATE TABLE IF NOT EXISTS skills (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    skill_name VARCHAR(100) NOT NULL,
    skill_level INT(3) DEFAULT 50,
    kategori VARCHAR(50),
    icon VARCHAR(255),
    display_order INT(3) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample skills
INSERT INTO skills (skill_name, skill_level, kategori, icon) VALUES 
('HTML/CSS', 90, 'Frontend', '🎨'),
('JavaScript', 85, 'Frontend', '⚡'),
('Three.js', 80, '3D Graphics', '🎮'),
('PHP', 75, 'Backend', '🐘'),
('MySQL', 80, 'Database', '🗄️'),
('React', 70, 'Frontend', '⚛️'),
('Node.js', 75, 'Backend', '🟢'),
('Git', 85, 'Tools', '📦');

-- ================================================
-- Views for Easy Data Access
-- ================================================

-- View: Recent Projects
CREATE OR REPLACE VIEW recent_projects AS
SELECT 
    id, 
    judul, 
    deskripsi, 
    gambar, 
    link,
    kategori,
    created_at 
FROM project 
WHERE status = 'active' 
ORDER BY created_at DESC 
LIMIT 10;

-- View: Unread Messages Count
CREATE OR REPLACE VIEW unread_messages_count AS
SELECT COUNT(*) as total 
FROM contact_messages 
WHERE status = 'unread';

-- ================================================
-- Stored Procedures (Optional Advanced Features)
-- ================================================

DELIMITER //

-- Procedure: Get Dashboard Stats
CREATE PROCEDURE GetDashboardStats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM project WHERE status = 'active') as total_projects,
        (SELECT COUNT(*) FROM contact_messages WHERE status = 'unread') as unread_messages,
        (SELECT COUNT(*) FROM skills) as total_skills,
        (SELECT nama FROM profile LIMIT 1) as profile_name;
END //

-- Procedure: Archive Old Projects
CREATE PROCEDURE ArchiveOldProjects(IN days INT)
BEGIN
    UPDATE project 
    SET status = 'archived' 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days DAY) 
    AND status = 'active';
END //

DELIMITER ;

-- ================================================
-- Indexes for Performance Optimization
-- ================================================

-- Add indexes to frequently queried columns
CREATE INDEX idx_project_status ON project(status);
CREATE INDEX idx_project_created ON project(created_at);
CREATE INDEX idx_contact_status ON contact_messages(status);
CREATE INDEX idx_skills_category ON skills(kategori);

-- ================================================
-- Database Triggers (Optional)
-- ================================================

DELIMITER //

-- Trigger: Update user last_login on login
CREATE TRIGGER update_last_login 
AFTER UPDATE ON user
FOR EACH ROW
BEGIN
    -- This would be handled by application logic
    -- Just a placeholder for demonstration
END //

DELIMITER ;

-- ================================================
-- Sample Queries for Testing
-- ================================================

-- Get all active projects
-- SELECT * FROM project WHERE status = 'active' ORDER BY created_at DESC;

-- Get profile with all information
-- SELECT * FROM profile LIMIT 1;

-- Get unread messages
-- SELECT * FROM contact_messages WHERE status = 'unread' ORDER BY created_at DESC;

-- Get projects by category
-- SELECT * FROM project WHERE kategori = 'Web Development' AND status = 'active';

-- Search projects
-- SELECT * FROM project WHERE (judul LIKE '%keyword%' OR deskripsi LIKE '%keyword%') AND status = 'active';

-- ================================================
-- Cleanup Queries (Use with Caution!)
-- ================================================

-- Reset all data (DANGER - Use only in development)
-- TRUNCATE TABLE contact_messages;
-- DELETE FROM project WHERE id > 3;
-- UPDATE user SET last_login = NULL;

-- ================================================
-- Backup Recommendation
-- ================================================
-- To backup: mysqldump -u root -p portfolio > portfolio_backup.sql
-- To restore: mysql -u root -p portfolio < portfolio_backup.sql

-- ================================================
-- Security Notes
-- ================================================
-- 1. Change default admin password immediately after installation
-- 2. Use strong passwords with password_hash() function
-- 3. Implement rate limiting for login attempts
-- 4. Use prepared statements (already implemented in PHP files)
-- 5. Regularly backup your database
-- 6. Keep MySQL updated to latest stable version
-- 7. Restrict database user permissions (don't use root in production)

-- ================================================
-- Installation Complete!
-- ================================================
-- Next steps:
-- 1. Import this file: mysql -u root -p < database.sql
-- 2. Update php/config.php with your database credentials
-- 3. Change default admin password from login page or database
-- 4. Upload your profile image to assets/images/
-- 5. Add your projects through admin panel
-- 6. Customize the website content

SELECT 'Database setup completed successfully!' as Status;
