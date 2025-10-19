<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($filters = []) {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.active = 1";
        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price <= ?";
            $params[] = $filters['max_price'];
        }

        $sql .= " ORDER BY p.featured DESC, p.created_at DESC";

        if (!empty($filters['limit'])) {
            $offset = !empty($filters['offset']) ? $filters['offset'] : 0;
            $sql .= " LIMIT ?, ?";
            $params[] = (int)$offset;
            $params[] = (int)$filters['limit'];
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $i => $value) {
            $stmt->bindValue($i + 1, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as total FROM products WHERE active = 1";
        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = '%' . $filters['search'] . '%';
            $params[] = '%' . $filters['search'] . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name
                                     FROM products p
                                     LEFT JOIN categories c ON p.category_id = c.id
                                     WHERE p.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name
                                     FROM products p
                                     LEFT JOIN categories c ON p.category_id = c.id
                                     WHERE p.slug = :slug AND p.active = 1");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function getFeatured($limit = 6) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name
                                     FROM products p
                                     LEFT JOIN categories c ON p.category_id = c.id
                                     WHERE p.active = 1 AND p.featured = 1
                                     ORDER BY p.created_at DESC
                                     LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $slug = $this->generateSlug($data['name']);

        $stmt = $this->db->prepare("INSERT INTO products (category_id, name, slug, description, price, image, stock, active, featured)
                                     VALUES (:category_id, :name, :slug, :description, :price, :image, :stock, :active, :featured)");

        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':slug' => $slug,
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':image' => $data['image'] ?? null,
            ':stock' => $data['stock'] ?? 0,
            ':active' => $data['active'] ?? 1,
            ':featured' => $data['featured'] ?? 0
        ]);
    }

    public function update($id, $data) {
        $slug = $this->generateSlug($data['name'], $id);

        $stmt = $this->db->prepare("UPDATE products SET
                                     category_id = :category_id,
                                     name = :name,
                                     slug = :slug,
                                     description = :description,
                                     price = :price,
                                     image = :image,
                                     stock = :stock,
                                     active = :active,
                                     featured = :featured
                                     WHERE id = :id");

        return $stmt->execute([
            ':id' => $id,
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':slug' => $slug,
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':image' => $data['image'],
            ':stock' => $data['stock'] ?? 0,
            ':active' => $data['active'] ?? 1,
            ':featured' => $data['featured'] ?? 0
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    private function generateSlug($name, $excludeId = null) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $originalSlug = $slug;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function slugExists($slug, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM products WHERE slug = :slug";
        $params = [':slug' => $slug];

        if ($excludeId) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function getTopSelling($limit = 10) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name,
                                     SUM(ti.quantity) as total_sold,
                                     SUM(ti.subtotal) as total_revenue
                                     FROM products p
                                     LEFT JOIN categories c ON p.category_id = c.id
                                     LEFT JOIN transaction_items ti ON p.id = ti.product_id
                                     LEFT JOIN transactions t ON ti.transaction_id = t.id
                                     WHERE t.status = 'finalized'
                                     GROUP BY p.id
                                     ORDER BY total_sold DESC
                                     LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
