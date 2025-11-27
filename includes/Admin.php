<?php
require_once 'database.php';

class Admin {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Authenticate admin user
    public function login($username, $password) {
        $this->db->query("SELECT * FROM admin_users WHERE (username = :username OR email = :email) AND status = 'active'");
        $this->db->bind(':username', $username);
        $this->db->bind(':email', $username); // Use email parameter for the second binding
        
        $user = $this->db->single();
        
        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            $this->updateLastLogin($user['id']);
            return $user;
        }
        
        return false;
    }

    // Get admin user by ID
    public function getAdminById($id) {
        $this->db->query("SELECT * FROM admin_users WHERE id = :id AND status = 'active'");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update last login timestamp
    public function updateLastLogin($id) {
        $this->db->query("UPDATE admin_users SET last_login = NOW() WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Create new admin user
    public function createAdmin($data) {
        $this->db->query("INSERT INTO admin_users (username, email, password, full_name, status) 
                          VALUES (:username, :email, :password, :full_name, :status)");
        
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':status', $data['status'] ?? 'active');
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    // Update admin profile
    public function updateProfile($id, $data) {
        $query = "UPDATE admin_users SET full_name = :full_name, email = :email";
        $params = [
            ':id' => $id,
            ':full_name' => $data['full_name'],
            ':email' => $data['email']
        ];

        // Only update password if provided
        if (!empty($data['password'])) {
            $query .= ", password = :password";
            $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $query .= " WHERE id = :id";

        $this->db->query($query);
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->execute();
    }

    // Check if username exists
    public function usernameExists($username, $excludeId = null) {
        $query = "SELECT id FROM admin_users WHERE username = :username";
        $params = [':username' => $username];

        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $this->db->query($query);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->single() !== false;
    }

    // Check if email exists
    public function emailExists($email, $excludeId = null) {
        $query = "SELECT id FROM admin_users WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $this->db->query($query);
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->single() !== false;
    }

    // Get dashboard statistics
    public function getDashboardStats() {
        $stats = [];

        // Total internships
        $this->db->query("SELECT COUNT(*) as total FROM internships");
        $result = $this->db->single();
        $stats['total_internships'] = $result['total'];

        // Active internships
        $this->db->query("SELECT COUNT(*) as total FROM internships WHERE status = 'active'");
        $result = $this->db->single();
        $stats['active_internships'] = $result['total'];

        // Featured internships
        $this->db->query("SELECT COUNT(*) as total FROM internships WHERE featured = 1 AND status = 'active'");
        $result = $this->db->single();
        $stats['featured_internships'] = $result['total'];

        // Total views
        $this->db->query("SELECT SUM(views) as total FROM internships");
        $result = $this->db->single();
        $stats['total_views'] = $result['total'] ?? 0;

        // Recent internships (last 7 days)
        $this->db->query("SELECT COUNT(*) as total FROM internships WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
        $result = $this->db->single();
        $stats['recent_internships'] = $result['total'];

        // Expiring soon (next 7 days)
        $this->db->query("SELECT COUNT(*) as total FROM internships WHERE application_deadline BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY) AND status = 'active'");
        $result = $this->db->single();
        $stats['expiring_soon'] = $result['total'];

        return $stats;
    }

    // Get recent activity
    public function getRecentActivity($limit = 10) {
        $this->db->query("SELECT i.title, i.company_name, i.created_at, au.full_name as created_by_name 
                          FROM internships i 
                          LEFT JOIN admin_users au ON i.created_by = au.id 
                          ORDER BY i.created_at DESC 
                          LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultset();
    }
}
?>

