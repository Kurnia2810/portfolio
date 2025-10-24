-- ================================================
-- Database Portfolio 3D Web Application - SUPABASE VERSION
-- ================================================
-- Database: PostgreSQL (Supabase)
-- Created: 2025
-- Description: Database struktur untuk Portfolio 3D dengan Supabase backend

-- ================================================
-- IMPORTANT: Run this in Supabase SQL Editor
-- Go to: Supabase Dashboard > SQL Editor > New Query
-- ================================================

-- Enable UUID extension (if not already enabled)
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- (Dihapus karena tidak diizinkan di Supabase)
-- ALTER DATABASE postgres SET "app.jwt_secret" TO 'your-jwt-secret';


-- ================================================
-- Table: users (Admin Users)
-- Note: Renamed from 'user' to 'users' (PostgreSQL best practice)
-- ================================================
CREATE TABLE IF NOT EXISTS users (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    last_login TIMESTAMP WITH TIME ZONE,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for username lookup
CREATE INDEX idx_users_username ON users(username);

-- Insert default admin user
-- Username: admin
-- Password: admin123 (hashed with bcrypt)
INSERT INTO users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@portfolio.com')
ON CONFLICT (username) DO NOTHING;

-- ================================================
-- Table: profile (User Profile Information)
-- ================================================
CREATE TABLE IF NOT EXISTS profile (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT 'default-profile.jpg',
    skills TEXT,
    phone VARCHAR(20),
    location VARCHAR(100),
    social_media JSONB,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Insert default profile data
INSERT INTO profile (nama, deskripsi, foto) VALUES 
('Your Name', 'Full Stack Developer & 3D Enthusiast. Passionate about creating interactive web experiences with Three.js and modern web technologies.', 'default-profile.jpg')
ON CONFLICT DO NOTHING;

-- ================================================
-- Table: project (Portfolio Projects)
-- ================================================
CREATE TABLE IF NOT EXISTS project (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT 'default-project.jpg',
    link VARCHAR(255),
    teknologi JSONB,
    kategori VARCHAR(50),
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'archived')),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create indexes for better query performance
CREATE INDEX idx_project_status ON project(status);
CREATE INDEX idx_project_created ON project(created_at DESC);
CREATE INDEX idx_project_kategori ON project(kategori);

-- Insert sample projects
INSERT INTO project (judul, deskripsi, gambar, link, kategori) VALUES 
('3D Portfolio Website', 'Interactive 3D portfolio built with Three.js featuring animated models and smooth transitions.', 'default-project.jpg', 'https://example.com/project1', 'Web Development'),
('E-Commerce Platform', 'Full-featured online store with payment integration, inventory management, and responsive design.', 'default-project.jpg', 'https://example.com/project2', 'Web Development'),
('Mobile App Design', 'Modern mobile application UI/UX design with focus on user experience and visual appeal.', 'default-project.jpg', 'https://example.com/project3', 'UI/UX Design')
ON CONFLICT DO NOTHING;

-- ================================================
-- Table: contact_messages (Contact Form Submissions)
-- ================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'unread' CHECK (status IN ('unread', 'read', 'replied')),
    ip_address VARCHAR(45),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create indexes
CREATE INDEX idx_contact_status ON contact_messages(status);
CREATE INDEX idx_contact_created ON contact_messages(created_at DESC);
CREATE INDEX idx_contact_email ON contact_messages(email);

-- ================================================
-- Table: settings (Website Settings)
-- ================================================
CREATE TABLE IF NOT EXISTS settings (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    description VARCHAR(255),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create index for setting_key
CREATE INDEX idx_settings_key ON settings(setting_key);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, description) VALUES 
('site_title', '3D Portfolio', 'Website title'),
('site_description', 'Interactive 3D Portfolio Website', 'Website description'),
('maintenance_mode', '0', 'Enable/disable maintenance mode'),
('contact_email', 'admin@portfolio.com', 'Contact email address')
ON CONFLICT (setting_key) DO NOTHING;

-- ================================================
-- Table: skills (Skills for Profile)
-- ================================================
CREATE TABLE IF NOT EXISTS skills (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    skill_name VARCHAR(100) NOT NULL,
    skill_level INTEGER DEFAULT 50 CHECK (skill_level >= 0 AND skill_level <= 100),
    kategori VARCHAR(50),
    icon VARCHAR(255),
    display_order INTEGER DEFAULT 0,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Create indexes
CREATE INDEX idx_skills_kategori ON skills(kategori);
CREATE INDEX idx_skills_order ON skills(display_order);

-- Insert sample skills
INSERT INTO skills (skill_name, skill_level, kategori, icon, display_order) VALUES 
('HTML/CSS', 90, 'Frontend', '🎨', 1),
('JavaScript', 85, 'Frontend', '⚡', 2),
('Three.js', 80, '3D Graphics', '🎮', 3),
('PHP', 75, 'Backend', '🐘', 4),
('PostgreSQL', 80, 'Database', '🗄️', 5),
('React', 70, 'Frontend', '⚛️', 6),
('Node.js', 75, 'Backend', '🟢', 7),
('Git', 85, 'Tools', '📦', 8)
ON CONFLICT DO NOTHING;

-- ================================================
-- Functions for Auto-updating updated_at timestamp
-- ================================================
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Create triggers for all tables
CREATE TRIGGER update_users_updated_at BEFORE UPDATE ON users
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_profile_updated_at BEFORE UPDATE ON profile
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_project_updated_at BEFORE UPDATE ON project
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_contact_messages_updated_at BEFORE UPDATE ON contact_messages
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_settings_updated_at BEFORE UPDATE ON settings
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_skills_updated_at BEFORE UPDATE ON skills
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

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

-- View: Dashboard Statistics
CREATE OR REPLACE VIEW dashboard_stats AS
SELECT 
    (SELECT COUNT(*) FROM project WHERE status = 'active') as total_projects,
    (SELECT COUNT(*) FROM contact_messages WHERE status = 'unread') as unread_messages,
    (SELECT COUNT(*) FROM skills) as total_skills,
    (SELECT nama FROM profile LIMIT 1) as profile_name;

-- ================================================
-- Row Level Security (RLS) Policies
-- ================================================
-- Enable RLS on all tables
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE profile ENABLE ROW LEVEL SECURITY;
ALTER TABLE project ENABLE ROW LEVEL SECURITY;
ALTER TABLE contact_messages ENABLE ROW LEVEL SECURITY;
ALTER TABLE settings ENABLE ROW LEVEL SECURITY;
ALTER TABLE skills ENABLE ROW LEVEL SECURITY;

-- Public read access for public tables
-- Profile - Public read
CREATE POLICY "Public can view profile" ON profile
    FOR SELECT USING (true);

-- Projects - Public read for active projects
CREATE POLICY "Public can view active projects" ON project
    FOR SELECT USING (status = 'active');

-- Skills - Public read
CREATE POLICY "Public can view skills" ON skills
    FOR SELECT USING (true);

-- Contact Messages - Public can insert (send messages)
CREATE POLICY "Public can send messages" ON contact_messages
    FOR INSERT WITH CHECK (true);

-- Admin policies would be added here with proper authentication
-- For now, we'll handle authentication via PHP session

-- ================================================
-- Functions for CRUD Operations
-- ================================================

-- Function: Get Dashboard Stats
CREATE OR REPLACE FUNCTION get_dashboard_stats()
RETURNS TABLE(
    total_projects BIGINT,
    unread_messages BIGINT,
    total_skills BIGINT,
    profile_name VARCHAR
) AS $$
BEGIN
    RETURN QUERY
    SELECT 
        (SELECT COUNT(*) FROM project WHERE status = 'active'),
        (SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'),
        (SELECT COUNT(*) FROM skills),
        (SELECT nama FROM profile LIMIT 1);
END;
$$ LANGUAGE plpgsql;

-- Function: Search Projects
CREATE OR REPLACE FUNCTION search_projects(search_term VARCHAR)
RETURNS TABLE(
    id UUID,
    judul VARCHAR,
    deskripsi TEXT,
    gambar VARCHAR,
    link VARCHAR,
    kategori VARCHAR
) AS $$
BEGIN
    RETURN QUERY
    SELECT 
        p.id,
        p.judul,
        p.deskripsi,
        p.gambar,
        p.link,
        p.kategori
    FROM project p
    WHERE 
        p.status = 'active' AND
        (p.judul ILIKE '%' || search_term || '%' OR 
         p.deskripsi ILIKE '%' || search_term || '%')
    ORDER BY p.created_at DESC;
END;
$$ LANGUAGE plpgsql;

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
-- SELECT * FROM search_projects('web');

-- Get dashboard stats
-- SELECT * FROM get_dashboard_stats();

-- ================================================
-- Storage Setup for Supabase
-- ================================================

-- Create storage bucket for images
-- This needs to be done via Supabase Dashboard > Storage
-- Bucket name: portfolio-images
-- Public access: Yes (for profile and project images)

-- Or via SQL:
-- INSERT INTO storage.buckets (id, name, public) 
-- VALUES ('portfolio-images', 'portfolio-images', true)
-- ON CONFLICT DO NOTHING;

-- ================================================
-- API Endpoints via Supabase
-- ================================================

-- All tables are automatically available via REST API:
-- GET    /rest/v1/project              - Get all projects
-- POST   /rest/v1/project              - Create project
-- PATCH  /rest/v1/project?id=eq.{id}   - Update project
-- DELETE /rest/v1/project?id=eq.{id}   - Delete project

-- Same pattern for all tables

-- ================================================
-- Security Notes for Supabase
-- ================================================

-- 1. Always use RLS (Row Level Security)
-- 2. Never expose your service_role key in frontend
-- 3. Use anon key for public access
-- 4. Use JWT tokens for authenticated requests
-- 5. Enable 2FA for Supabase account
-- 6. Regularly rotate API keys
-- 7. Monitor API usage in dashboard

-- ================================================
-- Backup & Restore
-- ================================================

-- Backup: Supabase provides automatic daily backups
-- Manual backup: Dashboard > Database > Backups
-- Point-in-time recovery available on paid plans

-- Restore from SQL:
-- Copy this entire file and run in SQL Editor

-- ================================================
-- Performance Optimization
-- ================================================

-- Indexes already created above for common queries
-- Additional optimization can be done via:

-- Analyze tables for query planner
ANALYZE users;
ANALYZE profile;
ANALYZE project;
ANALYZE contact_messages;
ANALYZE settings;
ANALYZE skills;

-- ================================================
-- Monitoring Queries
-- ================================================

-- Check table sizes
-- SELECT 
--     schemaname,
--     tablename,
--     pg_size_pretty(pg_total_relation_size(schemaname||'.'||tablename)) AS size
-- FROM pg_tables
-- WHERE schemaname = 'public'
-- ORDER BY pg_total_relation_size(schemaname||'.'||tablename) DESC;

-- Check index usage
-- SELECT 
--     schemaname,
--     tablename,
--     indexname,
--     idx_scan as index_scans
-- FROM pg_stat_user_indexes
-- ORDER BY idx_scan DESC;

-- ================================================
-- Installation Complete!
-- ================================================

SELECT 'Supabase database setup completed successfully!' as status,
       'Total tables created: 6' as tables_info,
       'Run this script in Supabase SQL Editor' as instruction;
