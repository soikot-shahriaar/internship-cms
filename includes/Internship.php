<?php
require_once 'database.php';

class Internship {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all active internships with pagination and filters
    public function getInternships($filters = [], $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $whereConditions = ["i.status = 'active'"];
        $params = [];

        // Add filters
        if (!empty($filters['search'])) {
            $whereConditions[] = "(i.title LIKE :search OR i.company_name LIKE :search OR i.location LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category'])) {
            $whereConditions[] = "i.category_id = :category";
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['location'])) {
            $whereConditions[] = "i.location LIKE :location";
            $params[':location'] = '%' . $filters['location'] . '%';
        }

        if (!empty($filters['location_type'])) {
            $whereConditions[] = "i.location_type = :location_type";
            $params[':location_type'] = $filters['location_type'];
        }

        if (isset($filters['min_stipend']) && $filters['min_stipend'] > 0) {
            $whereConditions[] = "i.stipend >= :min_stipend";
            $params[':min_stipend'] = $filters['min_stipend'];
        }

        if (isset($filters['max_stipend']) && $filters['max_stipend'] > 0) {
            $whereConditions[] = "i.stipend <= :max_stipend";
            $params[':max_stipend'] = $filters['max_stipend'];
        }

        $whereClause = implode(' AND ', $whereConditions);

        $query = "SELECT i.*, c.name as category_name, c.slug as category_slug 
                  FROM internships i 
                  LEFT JOIN categories c ON i.category_id = c.id 
                  WHERE $whereClause 
                  ORDER BY i.featured DESC, i.created_at DESC 
                  LIMIT :limit OFFSET :offset";

        $this->db->query($query);
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);

        return $this->db->resultset();
    }

    // Get total count for pagination
    public function getInternshipsCount($filters = []) {
        $whereConditions = ["status = 'active'"];
        $params = [];

        // Add same filters as getInternships
        if (!empty($filters['search'])) {
            $whereConditions[] = "(title LIKE :search OR company_name LIKE :search OR location LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category'])) {
            $whereConditions[] = "category_id = :category";
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['location'])) {
            $whereConditions[] = "location LIKE :location";
            $params[':location'] = '%' . $filters['location'] . '%';
        }

        if (!empty($filters['location_type'])) {
            $whereConditions[] = "location_type = :location_type";
            $params[':location_type'] = $filters['location_type'];
        }

        if (isset($filters['min_stipend']) && $filters['min_stipend'] > 0) {
            $whereConditions[] = "stipend >= :min_stipend";
            $params[':min_stipend'] = $filters['min_stipend'];
        }

        if (isset($filters['max_stipend']) && $filters['max_stipend'] > 0) {
            $whereConditions[] = "stipend <= :max_stipend";
            $params[':max_stipend'] = $filters['max_stipend'];
        }

        $whereClause = implode(' AND ', $whereConditions);

        $this->db->query("SELECT COUNT(*) as total FROM internships WHERE $whereClause");
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        $result = $this->db->single();
        return $result['total'];
    }

    // Get single internship by ID
    public function getInternshipById($id) {
        $this->db->query("SELECT i.*, c.name as category_name, c.slug as category_slug 
                          FROM internships i 
                          LEFT JOIN categories c ON i.category_id = c.id 
                          WHERE i.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get all internships for admin (including inactive)
    public function getAllInternships($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $this->db->query("SELECT i.*, c.name as category_name, au.username as created_by_name 
                          FROM internships i 
                          LEFT JOIN categories c ON i.category_id = c.id 
                          LEFT JOIN admin_users au ON i.created_by = au.id 
                          ORDER BY i.created_at DESC 
                          LIMIT :limit OFFSET :offset");
        
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $this->db->bind(':offset', $offset, PDO::PARAM_INT);
        
        return $this->db->resultset();
    }

    // Get total count for admin pagination
    public function getAllInternshipsCount() {
        $this->db->query("SELECT COUNT(*) as total FROM internships");
        $result = $this->db->single();
        return $result['total'];
    }

    // Create new internship
    public function createInternship($data) {
        $this->db->query("INSERT INTO internships (title, company_name, company_website, location, location_type, category_id, duration, stipend, stipend_type, description, requirements, responsibilities, skills_required, application_email, application_url, application_deadline, start_date, positions_available, status, featured, created_by) 
                          VALUES (:title, :company_name, :company_website, :location, :location_type, :category_id, :duration, :stipend, :stipend_type, :description, :requirements, :responsibilities, :skills_required, :application_email, :application_url, :application_deadline, :start_date, :positions_available, :status, :featured, :created_by)");

        // Bind parameters
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':company_name', $data['company_name']);
        $this->db->bind(':company_website', $data['company_website']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':location_type', $data['location_type']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':duration', $data['duration']);
        $this->db->bind(':stipend', $data['stipend']);
        $this->db->bind(':stipend_type', $data['stipend_type']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':requirements', $data['requirements']);
        $this->db->bind(':responsibilities', $data['responsibilities']);
        $this->db->bind(':skills_required', $data['skills_required']);
        $this->db->bind(':application_email', $data['application_email']);
        $this->db->bind(':application_url', $data['application_url']);
        $this->db->bind(':application_deadline', $data['application_deadline']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':positions_available', $data['positions_available']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':featured', $data['featured'] ? 1 : 0);
        $this->db->bind(':created_by', $data['created_by']);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    // Update internship
    public function updateInternship($id, $data) {
        $this->db->query("UPDATE internships SET 
                          title = :title, 
                          company_name = :company_name, 
                          company_website = :company_website, 
                          location = :location, 
                          location_type = :location_type, 
                          category_id = :category_id, 
                          duration = :duration, 
                          stipend = :stipend, 
                          stipend_type = :stipend_type, 
                          description = :description, 
                          requirements = :requirements, 
                          responsibilities = :responsibilities, 
                          skills_required = :skills_required, 
                          application_email = :application_email, 
                          application_url = :application_url, 
                          application_deadline = :application_deadline, 
                          start_date = :start_date, 
                          positions_available = :positions_available, 
                          status = :status, 
                          featured = :featured 
                          WHERE id = :id");

        // Bind parameters
        $this->db->bind(':id', $id);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':company_name', $data['company_name']);
        $this->db->bind(':company_website', $data['company_website']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':location_type', $data['location_type']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':duration', $data['duration']);
        $this->db->bind(':stipend', $data['stipend']);
        $this->db->bind(':stipend_type', $data['stipend_type']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':requirements', $data['requirements']);
        $this->db->bind(':responsibilities', $data['responsibilities']);
        $this->db->bind(':skills_required', $data['skills_required']);
        $this->db->bind(':application_email', $data['application_email']);
        $this->db->bind(':application_url', $data['application_url']);
        $this->db->bind(':application_deadline', $data['application_deadline']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':positions_available', $data['positions_available']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':featured', $data['featured'] ? 1 : 0);

        return $this->db->execute();
    }

    // Delete internship
    public function deleteInternship($id) {
        $this->db->query("DELETE FROM internships WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Increment view count
    public function incrementViews($id) {
        $this->db->query("UPDATE internships SET views = views + 1 WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Get featured internships
    public function getFeaturedInternships($limit = 5) {
        $this->db->query("SELECT i.*, c.name as category_name 
                          FROM internships i 
                          LEFT JOIN categories c ON i.category_id = c.id 
                          WHERE i.status = 'active' AND i.featured = 1 
                          ORDER BY i.created_at DESC 
                          LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultset();
    }

    // Get recent internships
    public function getRecentInternships($limit = 10) {
        $this->db->query("SELECT i.*, c.name as category_name 
                          FROM internships i 
                          LEFT JOIN categories c ON i.category_id = c.id 
                          WHERE i.status = 'active' 
                          ORDER BY i.created_at DESC 
                          LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultset();
    }

    // Get unique locations
    public function getUniqueLocations() {
        $this->db->query("SELECT DISTINCT location FROM internships WHERE status = 'active' ORDER BY location");
        return $this->db->resultset();
    }
}
?>

