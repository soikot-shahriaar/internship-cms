# Internship Listing CMS

A comprehensive Content Management System for internship listings built with PHP and MySQL. This system allows companies and administrators to post internship opportunities while providing students and visitors with an intuitive interface to browse and apply for positions.

## 📋 Table of Contents

- [Project Overview](#project-overview)
- [Technologies Used](#technologies-used)
- [Key Features](#key-features)
- [User Roles](#user-roles)
- [Project Structure](#project-structure)
- [Setup Instructions](#setup-instructions)
- [Usage](#usage)
- [Intended Use](#intended-use)
- [License](#-license)

## 🎯 Project Overview

The Internship Listing CMS is a robust web application designed to streamline the process of posting, managing, and discovering internship opportunities. Built with modern web technologies and security best practices, it provides a complete solution for educational institutions, companies, and students.

**Key Benefits:**
- **For Companies:** Easy posting and management of internship positions
- **For Students:** Simple browsing and application process
- **For Administrators:** Comprehensive dashboard with analytics and control
- **For Institutions:** Professional platform to showcase opportunities

## 🛠️ Technologies Used

### Backend Technologies
- **PHP 8.0+** - Server-side scripting language
- **MySQL 8.0+** - Relational database management system
- **Apache/Nginx** - Web server software

### Frontend Technologies
- **HTML5** - Semantic markup
- **CSS3** - Styling and responsive design
- **JavaScript (ES6+)** - Client-side interactivity
- **Bootstrap 5** - CSS framework for responsive design
- **Font Awesome** - Icon library

### Security & Performance
- **Argon2ID** - Password hashing algorithm
- **CSRF Protection** - Cross-site request forgery prevention
- **SQL Injection Prevention** - Prepared statements
- **XSS Protection** - Input sanitization and output escaping
- **Session Management** - Secure user sessions

### Development Tools
- **Git** - Version control
- **Composer** - PHP dependency management (if extended)
- **XAMPP/WAMP** - Local development environment

## ✨ Key Features

### 🎨 User Interface
- **Responsive Design** - Works seamlessly on all devices
- **Modern UI/UX** - Clean, intuitive interface
- **Bootstrap Framework** - Professional appearance
- **Mobile-First Approach** - Optimized for mobile users

### 🔐 Security Features
- **Admin Authentication** - Secure login system
- **Password Hashing** - Industry-standard security
- **CSRF Protection** - Form security
- **Input Validation** - Data sanitization
- **Session Security** - Protected user sessions
- **Rate Limiting** - Login attempt protection

### 📊 Management Capabilities
- **CRUD Operations** - Complete internship management
- **Category System** - Organized job classifications
- **Featured Listings** - Highlight important positions
- **View Tracking** - Analytics and insights
- **Bulk Operations** - Efficient management tools

### 🔍 Search & Filtering
- **Advanced Search** - Keyword-based search
- **Category Filtering** - Job type selection
- **Location Filtering** - Geographic search
- **Stipend Filtering** - Salary range options
- **Status Filtering** - Active/expired positions

## 👥 User Roles

### 👨‍💼 **Administrators**
- **Full System Access** - Complete control over the CMS
- **User Management** - Create and manage admin accounts
- **Content Management** - Post, edit, and delete internships
- **System Configuration** - Modify settings and preferences
- **Analytics Access** - View system statistics and reports

### 🏢 **Companies/Employers**
- **Internship Posting** - Create and manage job listings
- **Profile Management** - Update company information
- **Application Review** - View and manage applications
- **Analytics Dashboard** - Track listing performance

### 👨‍🎓 **Students/Job Seekers**
- **Browse Internships** - Search and filter opportunities
- **View Details** - Access complete job information
- **Apply for Positions** - Submit applications
- **Save Favorites** - Bookmark interesting positions
- **Profile Creation** - Build professional profiles

### 👥 **General Visitors**
- **Public Access** - Browse available opportunities
- **Search Functionality** - Find relevant positions
- **Company Information** - Learn about employers
- **Contact Options** - Reach out for more information

## 📁 Project Structure

```
internship-cms/
├── 📁 admin/                      # Admin panel files
│   ├── 📁 includes/              # Admin-specific includes
│   │   ├── 📄 header.php         # Admin header template
│   │   ├── 📄 sidebar.php        # Admin navigation sidebar
│   │   └── 📄 footer.php         # Admin footer template
│   ├── 📁 internships/           # Internship management
│   │   ├── 📄 index.php          # List all internships
│   │   ├── 📄 create.php         # Create new internship
│   │   ├── 📄 edit.php           # Edit existing internship
│   │   ├── 📄 view.php           # View internship details
│   │   └── 📄 delete.php         # Delete internship
│   ├── 📄 dashboard.php          # Admin dashboard
│   ├── 📄 login.php              # Admin login page
│   └── 📄 logout.php             # Admin logout handler
├── 📁 includes/                   # Core system files
│   ├── 📄 config.php             # Database and site configuration
│   ├── 📄 database.php           # Database connection handler
│   ├── 📄 functions.php          # Common utility functions
│   ├── 📄 security.php           # Security utilities and classes
│   ├── 📄 Admin.php              # Admin user model
│   ├── 📄 Internship.php         # Internship model
│   └── 📄 Category.php           # Category model
├── 📁 public/                     # Public-facing files
│   ├── 📁 includes/              # Public template files
│   │   ├── 📄 header.php         # Public header template
│   │   └── 📄 footer.php         # Public footer template
│   ├── 📄 index.php              # Homepage with listings
│   ├── 📄 internship.php         # Individual internship page
│   ├── 📄 about.php              # About page
│   └── 📄 contact.php            # Contact page
├── 📁 sql/                        # Database files
│   └── 📄 database_setup.sql     # Database schema and sample data
├── 📁 assets/                     # Static assets
│   ├── 📁 css/                   # Custom stylesheets
│   ├── 📁 js/                    # Custom JavaScript
│   └── 📁 images/                # Image files
├── 📄 .htaccess                   # Apache configuration
└── 📄 README.md                   # This documentation file
```

## 🚀 Setup Instructions

### Prerequisites
- **Web Server:** Apache 2.4+ or Nginx 1.18+
- **PHP:** 7.4 or higher (8.0+ recommended)
- **MySQL:** 5.7 or higher (8.0+ recommended)
- **Memory:** Minimum 128MB PHP memory limit

### Step 1: Environment Setup
1. **Install XAMPP/WAMP** for local development
2. **Start Services:** Apache and MySQL
3. **Verify PHP Extensions:** mysqli, session, filter, hash, json, mbstring

### Step 2: Project Installation
```bash
# Clone or download the project
cd /path/to/htdocs
# Extract project files to 'internship-cms' folder
```

### Step 3: Database Configuration
1. **Create Database:**
```sql
CREATE DATABASE internship_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Import Schema:**
```bash
mysql -u root -p internship_cms < sql/database_setup.sql
```

3. **Configure Database and Site URL:**
```bash
cp includes/config.example.php includes/config.php
# Edit includes/config.php with your database credentials
# Set SITE_URL to your project URL (e.g., 'http://localhost/internship-cms')
# Note: Do not include port numbers unless using a non-standard port
```

### Step 4: Web Server Configuration
1. **Apache (.htaccess):** Already configured in the project
2. **Nginx:** Update your server block configuration
3. **Permissions:** Ensure proper file permissions (755 for dirs, 644 for files)

### Step 5: Initial Setup
1. **Access Admin Panel:** Navigate to `/admin/login.php`
2. **Default Credentials:** Check the database setup file
3. **Test Installation:** Verify all features are working

## 📖 Usage

### 🎯 For Administrators

#### Dashboard Access
- Navigate to `/admin/login.php`
- Enter admin credentials
- Access comprehensive dashboard

#### Managing Internships
1. **Create New:** Admin Panel → Internships → Add New
2. **Edit Existing:** Admin Panel → Internships → Edit
3. **Delete:** Admin Panel → Internships → Delete
4. **Feature:** Mark important positions as featured

#### System Management
- **User Accounts:** Manage admin users
- **Categories:** Organize job types
- **Analytics:** View system statistics
- **Settings:** Configure system preferences

### 🌐 For Public Users

#### Browsing Internships
1. **Homepage:** View featured and recent opportunities
2. **Search:** Use keyword search functionality
3. **Filter:** Apply category, location, and stipend filters
4. **Pagination:** Navigate through multiple pages

#### Applying for Positions
1. **View Details:** Click on internship title
2. **Read Requirements:** Review job description
3. **Contact Company:** Use provided application method
4. **Follow Up:** Maintain professional communication

## 🎯 Intended Use

### 🏫 **Educational Institutions**
- **Career Centers:** Showcase available opportunities
- **Universities:** Connect students with employers
- **Colleges:** Facilitate internship programs
- **Training Centers:** Promote skill development

### 🏢 **Companies and Organizations**
- **Startups:** Find talented interns
- **Corporations:** Recruit future employees
- **Non-profits:** Offer learning opportunities
- **Government:** Provide public service internships

### 👨‍🎓 **Students and Job Seekers**
- **Undergraduates:** Find relevant experience
- **Graduates:** Explore career opportunities
- **Career Changers:** Discover new industries
- **International Students:** Access global opportunities

### 🌍 **Use Cases**
- **Academic Internships:** University-company partnerships
- **Summer Programs:** Seasonal opportunities
- **Virtual Internships:** Remote work experience
- **Industry-Specific:** Technology, marketing, finance, design
- **International Programs:** Cross-border opportunities

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---