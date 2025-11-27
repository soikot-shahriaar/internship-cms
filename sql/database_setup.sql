-- Internship CMS Database Setup
-- Run this script to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS internship_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE internship_cms;

-- Create admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create internships table
CREATE TABLE IF NOT EXISTS internships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    company_website VARCHAR(255),
    location VARCHAR(100) NOT NULL,
    location_type ENUM('remote', 'onsite', 'hybrid') DEFAULT 'onsite',
    category_id INT,
    duration VARCHAR(50) NOT NULL,
    stipend DECIMAL(10,2) DEFAULT 0,
    stipend_type ENUM('monthly', 'weekly', 'total', 'unpaid') DEFAULT 'monthly',
    description TEXT NOT NULL,
    requirements TEXT NOT NULL,
    responsibilities TEXT,
    skills_required TEXT,
    application_email VARCHAR(100),
    application_url VARCHAR(255),
    application_deadline DATE,
    start_date DATE,
    positions_available INT DEFAULT 1,
    status ENUM('active', 'inactive', 'expired') DEFAULT 'active',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES admin_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_category (category_id),
    INDEX idx_location (location),
    INDEX idx_featured (featured),
    INDEX idx_created_at (created_at)
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, email, password, full_name) VALUES 
('admin', 'admin@internshipcms.com', '$2y$10$8K1p/a0dL1LXMIgoEDFrwO.e6qO6VqXZxKxHjQN8qKxHjQN8qKxHjQ', 'System Administrator');

-- Insert default categories
INSERT INTO categories (name, slug, description) VALUES 
('Technology', 'technology', 'Software development, IT, and tech-related internships'),
('Marketing', 'marketing', 'Digital marketing, content marketing, and advertising internships'),
('Finance', 'finance', 'Banking, accounting, and financial services internships'),
('Design', 'design', 'Graphic design, UI/UX, and creative design internships'),
('Sales', 'sales', 'Sales, business development, and customer relations internships'),
('Human Resources', 'human-resources', 'HR, recruitment, and people operations internships'),
('Content Writing', 'content-writing', 'Content creation, copywriting, and editorial internships'),
('Research', 'research', 'Market research, data analysis, and academic research internships'),
('Operations', 'operations', 'Business operations, logistics, and project management internships'),
('Other', 'other', 'Miscellaneous internship opportunities');

-- Insert sample internship data
INSERT INTO internships (title, company_name, company_website, location, location_type, category_id, duration, stipend, stipend_type, description, requirements, responsibilities, skills_required, application_email, application_deadline, start_date, positions_available, featured, created_by) VALUES 

('Full Stack Developer Intern', 'TechCorp Solutions', 'https://techcorp.com', 'Bangalore', 'onsite', 1, '6 months', 25000.00, 'monthly', 
'Join our dynamic development team and work on cutting-edge web applications. You will gain hands-on experience with modern web technologies and contribute to real-world projects that impact thousands of users.',
'Currently pursuing or recently completed degree in Computer Science, IT, or related field. Basic knowledge of web development technologies. Strong problem-solving skills and eagerness to learn.',
'Develop and maintain web applications using modern frameworks. Collaborate with senior developers on feature implementation. Participate in code reviews and testing. Assist in debugging and troubleshooting.',
'HTML, CSS, JavaScript, React, Node.js, MySQL, Git',
'careers@techcorp.com', '2025-09-15', '2025-10-01', 2, TRUE, 1),

('Digital Marketing Intern', 'Creative Agency Pro', 'https://creativeagency.com', 'Mumbai', 'hybrid', 2, '4 months', 15000.00, 'monthly',
'Exciting opportunity to work with a leading creative agency on diverse marketing campaigns. Learn digital marketing strategies, social media management, and content creation while working with top brands.',
'Marketing, Business, or Communications student. Basic understanding of social media platforms. Creative mindset and excellent communication skills.',
'Assist in creating social media content and campaigns. Conduct market research and competitor analysis. Support email marketing initiatives. Help with content creation and copywriting.',
'Social Media Marketing, Content Creation, Google Analytics, Canva, Email Marketing',
'hr@creativeagency.com', '2025-09-20', '2025-10-15', 1, FALSE, 1),

('UI/UX Design Intern', 'DesignHub Studio', 'https://designhub.com', 'Remote', 'remote', 4, '3 months', 20000.00, 'monthly',
'Work with our award-winning design team to create intuitive and beautiful user experiences. Perfect opportunity for design students to build a strong portfolio while working on real client projects.',
'Design student or recent graduate. Proficiency in design tools like Figma, Adobe Creative Suite. Understanding of design principles and user-centered design.',
'Create wireframes, mockups, and prototypes. Assist in user research and usability testing. Collaborate with developers on design implementation. Maintain design systems and style guides.',
'Figma, Adobe Creative Suite, Prototyping, User Research, Design Systems',
'design@designhub.com', '2025-09-10', '2025-09-25', 1, TRUE, 1),

('Business Analyst Intern', 'FinanceFirst Corp', 'https://financefirst.com', 'Delhi', 'onsite', 3, '6 months', 22000.00, 'monthly',
'Join our business analysis team and gain exposure to financial modeling, data analysis, and strategic planning. Work directly with senior analysts on high-impact projects.',
'Business, Finance, or Economics student. Strong analytical skills. Proficiency in Excel and basic knowledge of data analysis tools.',
'Assist in financial modeling and analysis. Prepare reports and presentations. Support strategic planning initiatives. Conduct market research and competitive analysis.',
'Excel, PowerPoint, Data Analysis, Financial Modeling, SQL',
'internships@financefirst.com', '2025-09-25', '2025-10-10', 1, FALSE, 1),

('Content Writing Intern', 'MediaWorks Publishing', 'https://mediaworks.com', 'Pune', 'hybrid', 7, '4 months', 12000.00, 'monthly',
'Create engaging content for various digital platforms. Work with our editorial team to produce high-quality articles, blog posts, and marketing copy for diverse clients.',
'English, Journalism, or Communications student. Excellent writing skills. Creativity and attention to detail. Basic SEO knowledge is a plus.',
'Write blog posts, articles, and web content. Assist in content strategy development. Proofread and edit content. Research topics and industry trends.',
'Content Writing, SEO, Research, Editing, WordPress',
'content@mediaworks.com', '2025-09-30', '2025-10-20', 2, FALSE, 1);

-- Create indexes for better performance
CREATE INDEX idx_internships_search ON internships(title, company_name, location);
CREATE INDEX idx_internships_stipend ON internships(stipend);
CREATE INDEX idx_internships_deadline ON internships(application_deadline);

-- Create view for active internships with category names
CREATE VIEW active_internships AS
SELECT 
    i.*,
    c.name as category_name,
    c.slug as category_slug
FROM internships i
LEFT JOIN categories c ON i.category_id = c.id
WHERE i.status = 'active' AND (i.application_deadline IS NULL OR i.application_deadline >= CURDATE())
ORDER BY i.featured DESC, i.created_at DESC;

