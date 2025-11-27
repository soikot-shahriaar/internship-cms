<?php
// Complete database setup script
echo "<h2>Internship CMS Database Setup</h2>";

try {
    // Connect to MySQL without specifying database
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✓ Connected to MySQL successfully</p>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS internship_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✓ Database 'internship_cms' created/verified</p>";
    
    // Select the database
    $pdo->exec("USE internship_cms");
    
    // Create tables
    $tables = [
        'admin_users' => "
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
            )
        ",
        'categories' => "
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL UNIQUE,
                slug VARCHAR(100) NOT NULL UNIQUE,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ",
        'internships' => "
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
            )
        "
    ];
    
    foreach ($tables as $tableName => $sql) {
        $pdo->exec($sql);
        echo "<p style='color: green;'>✓ Table '$tableName' created/verified</p>";
    }
    
    // Insert default categories
    $categories = [
        ['Technology', 'technology', 'Software development, IT, and tech-related internships'],
        ['Marketing', 'marketing', 'Digital marketing, content marketing, and advertising internships'],
        ['Finance', 'finance', 'Banking, accounting, and financial services internships'],
        ['Design', 'design', 'Graphic design, UI/UX, and creative design internships'],
        ['Sales', 'sales', 'Sales, business development, and customer relations internships'],
        ['Human Resources', 'human-resources', 'HR, recruitment, and people operations internships'],
        ['Content Writing', 'content-writing', 'Content creation, copywriting, and editorial internships'],
        ['Research', 'research', 'Market research, data analysis, and academic research internships'],
        ['Operations', 'operations', 'Business operations, logistics, and project management internships'],
        ['Other', 'other', 'Miscellaneous internship opportunities']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)");
    foreach ($categories as $category) {
        $stmt->execute($category);
    }
    echo "<p style='color: green;'>✓ Default categories inserted</p>";
    
    // Create admin user with proper password hash
    $adminPassword = 'admin123';
    $adminHash = password_hash($adminPassword, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO admin_users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', 'admin@internshipcms.com', $adminHash, 'System Administrator']);
    echo "<p style='color: green;'>✓ Admin user created</p>";
    
    // Insert sample internship data
    $sampleInternships = [
        [
            'Full Stack Developer Intern',
            'TechCorp Solutions',
            'https://techcorp.com',
            'Bangalore',
            'onsite',
            1, // Technology category
            '6 months',
            25000.00,
            'monthly',
            'Join our dynamic development team and work on cutting-edge web applications.',
            'Currently pursuing or recently completed degree in Computer Science, IT, or related field.',
            'Develop and maintain web applications using modern frameworks.',
            'HTML, CSS, JavaScript, React, Node.js, MySQL, Git',
            'careers@techcorp.com',
            '2025-09-15',
            '2025-10-01',
            2,
            TRUE,
            1
        ]
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO internships (title, company_name, company_website, location, location_type, category_id, duration, stipend, stipend_type, description, requirements, responsibilities, skills_required, application_email, application_deadline, start_date, positions_available, featured, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($sampleInternships as $internship) {
        $stmt->execute($internship);
    }
    echo "<p style='color: green;'>✓ Sample internship data inserted</p>";
    
    echo "<hr>";
    echo "<h3 style='color: green;'>🎉 Database setup completed successfully!</h3>";
    echo "<p><strong>Admin Login:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "<li><strong>Email:</strong> admin@internshipcms.com</li>";
    echo "</ul>";
    
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Test the main site: <a href='index.php'>index.php</a></li>";
    echo "<li>Access admin panel: <a href='admin/login.php'>admin/login.php</a></li>";
    echo "<li>Test database connection: <a href='db_test.php'>db_test.php</a></li>";
    echo "</ol>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database setup failed: " . $e->getMessage() . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>MySQL service is running in XAMPP</li>";
    echo "<li>Username 'root' and empty password are correct</li>";
    echo "<li>You have permission to create databases</li>";
    echo "</ul>";
}
?>
