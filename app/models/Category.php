<?php
class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($activeOnly = false) {
        $sql = "SELECT * FROM categories";

        if ($activeOnly) {
            $sql .= " WHERE active = 1";
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = :slug AND active = 1");
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function create($data) {
        $slug = $this->generateSlug($data['name']);

        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description, image, active)
                                     VALUES (:name, :slug, :description, :image, :active)");

        return $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $slug,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
            ':active' => $data['active'] ?? 1
        ]);
    }

    public function update($id, $data) {
        $slug = $this->generateSlug($data['name'], $id);

        $stmt = $this->db->prepare("UPDATE categories SET
                                     name = :name,
                                     slug = :slug,
                                     description = :description,
                                     image = :image,
                                     active = :active
                                     WHERE id = :id");

        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':slug' => $slug,
            ':description' => $data['description'] ?? null,
            ':image' => $data['image'] ?? null,
            ':active' => $data['active'] ?? 1
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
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
        $sql = "SELECT COUNT(*) as count FROM categories WHERE slug = :slug";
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

    public function getWithProductCount() {
        $stmt = $this->db->prepare("SELECT c.*, COUNT(p.id) as product_count
                                     FROM categories c
                                     LEFT JOIN products p ON c.id = p.category_id AND p.active = 1
                                     WHERE c.active = 1
                                     GROUP BY c.id
                                     ORDER BY c.name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
