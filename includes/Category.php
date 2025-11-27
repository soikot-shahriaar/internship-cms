<?php
require_once 'database.php';

class Category {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all categories
    public function getAllCategories() {
        $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $this->db->resultset();
    }

    // Get category by ID
    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM categories WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get category by slug
    public function getCategoryBySlug($slug) {
        $this->db->query("SELECT * FROM categories WHERE slug = :slug");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Get categories with internship count
    public function getCategoriesWithCount() {
        $this->db->query("SELECT c.*, COUNT(i.id) as internship_count 
                          FROM categories c 
                          LEFT JOIN internships i ON c.id = i.category_id AND i.status = 'active' 
                          GROUP BY c.id 
                          ORDER BY c.name ASC");
        return $this->db->resultset();
    }

    // Create new category
    public function createCategory($data) {
        $this->db->query("INSERT INTO categories (name, slug, description) 
                          VALUES (:name, :slug, :description)");
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    // Update category
    public function updateCategory($id, $data) {
        $this->db->query("UPDATE categories SET 
                          name = :name, 
                          slug = :slug, 
                          description = :description 
                          WHERE id = :id");
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':description', $data['description']);
        
        return $this->db->execute();
    }

    // Delete category
    public function deleteCategory($id) {
        // First, set category_id to NULL for all internships in this category
        $this->db->query("UPDATE internships SET category_id = NULL WHERE category_id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();

        // Then delete the category
        $this->db->query("DELETE FROM categories WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Check if category name exists
    public function nameExists($name, $excludeId = null) {
        $query = "SELECT id FROM categories WHERE name = :name";
        $params = [':name' => $name];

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

    // Check if category slug exists
    public function slugExists($slug, $excludeId = null) {
        $query = "SELECT id FROM categories WHERE slug = :slug";
        $params = [':slug' => $slug];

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

    // Generate unique slug from name
    public function generateSlug($name, $excludeId = null) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');

        $originalSlug = $slug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
?>

