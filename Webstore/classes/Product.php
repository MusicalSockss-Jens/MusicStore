<?php
/**
 * Product Class for Instruments
 */
class Product {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Get all active instruments
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT * FROM instruments WHERE is_active = 1 ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$limit, $offset]);
        }
        return $this->db->fetchAll($sql);
    }

    /**
     * Get instrument by ID
     */
    public function getById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM instruments WHERE id = ? AND is_active = 1",
            [$id]
        );
    }

    /**
     * Get instrument by slug
     */
    public function getBySlug($slug) {
        return $this->db->fetchOne(
            "SELECT * FROM instruments WHERE slug = ? AND is_active = 1",
            [$slug]
        );
    }

    /**
     * Get instruments by category
     */
    public function getByCategory($categoryId, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM instruments WHERE category_id = ? AND is_active = 1 ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$categoryId, $limit, $offset]);
        }
        return $this->db->fetchAll($sql, [$categoryId]);
    }

    /**
     * Search instruments
     */
    public function search($query, $limit = null, $offset = 0) {
        $searchTerm = "%$query%";
        $sql = "SELECT * FROM instruments WHERE is_active = 1 AND (name LIKE ? OR brand LIKE ? OR description LIKE ?) ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        }
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }

    /**
     * Filtered list with sorting
     */
    public function getFiltered(array $filters = []) {
        $sql = "SELECT * FROM instruments WHERE is_active = 1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR brand LIKE ? OR description LIKE ?)";
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term, $term);
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = (int)$filters['category_id'];
        }

        if (!empty($filters['brand'])) {
            $sql .= " AND brand = ?";
            $params[] = $filters['brand'];
        }

        if (!empty($filters['skill_level'])) {
            $sql .= " AND skill_level = ?";
            $params[] = $filters['skill_level'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $sql .= " AND price >= ?";
            $params[] = (float)$filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $sql .= " AND price <= ?";
            $params[] = (float)$filters['max_price'];
        }

        // Sorting
        $sort = $filters['sort'] ?? 'newest';
        $orderMap = [
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC',
            'name_asc' => 'name ASC',
            'name_desc' => 'name DESC',
            'newest' => 'created_at DESC'
        ];
        $orderBy = $orderMap[$sort] ?? $orderMap['newest'];
        $sql .= " ORDER BY " . $orderBy;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get instrument images
     */
    public function getImages($instrumentId) {
        return $this->db->fetchAll(
            "SELECT * FROM images WHERE instrument_id = ? ORDER BY position ASC",
            [$instrumentId]
        );
    }

    /**
     * Get instrument finishes
     */
    public function getFinishes($instrumentId) {
        return $this->db->fetchAll(
            "SELECT f.* FROM finishes f 
             INNER JOIN instrument_finishes inf ON f.id = inf.finish_id 
             WHERE inf.instrument_id = ?",
            [$instrumentId]
        );
    }

    /**
     * Get all categories
     */
    public function getCategories() {
        return $this->db->fetchAll(
            "SELECT * FROM categories ORDER BY name ASC"
        );
    }

    public function getBrands() {
        return $this->db->fetchAll("SELECT DISTINCT brand FROM instruments WHERE is_active = 1 AND brand <> '' ORDER BY brand ASC");
    }

    /**
     * Get category by ID
     */
    public function getCategoryById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM categories WHERE id = ?",
            [$id]
        );
    }

    /**
     * Create new instrument (admin)
     */
    public function create($data) {
        return $this->db->insert('instruments', $data);
    }

    /**
     * Update instrument (admin)
     */
    public function update($id, $data) {
        $this->db->update('instruments', $data, 'id = ?', [$id]);
    }

    /**
     * Delete instrument (admin)
     */
    public function delete($id) {
        $this->db->delete('instruments', 'id = ?', [$id]);
    }
}
?>
