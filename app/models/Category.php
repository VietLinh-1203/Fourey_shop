<?php
// Model Danh mục - ánh xạ bảng `categories` (MaDM, TenDM, MoTa)
class Category
{
    private $db;
    public function __construct() { $this->db = Database::pdo(); }

    private function hydrate(array $row): array
    {
        // slug = mã danh mục để dùng cho liên kết lọc sản phẩm
        $row['slug'] = (string)$row['id'];
        $row['icon'] = $row['icon'] ?? '📦';
        return $row;
    }

    public function all(): array
    {
        $sql = "SELECT MaDM AS id, TenDM AS name, MoTa AS description
                FROM categories ORDER BY MaDM ASC";
        $rows = $this->db->query($sql)->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    // Danh mục kèm số lượng sản phẩm (dùng cho trang quản trị)
    public function allWithCount(): array
    {
        $sql = "SELECT c.MaDM AS id, c.TenDM AS name, c.MoTa AS description,
                       COUNT(p.MaSP) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.MaDM = c.MaDM
                GROUP BY c.MaDM, c.TenDM, c.MoTa
                ORDER BY c.MaDM ASC";
        $rows = $this->db->query($sql)->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT MaDM AS id, TenDM AS name, MoTa AS description
                FROM categories WHERE MaDM = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->find((int)$slug);
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }

    // ---- Admin CRUD ----
    public function create(array $d): void
    {
        $stmt = $this->db->prepare("INSERT INTO categories (TenDM, MoTa) VALUES (?, ?)");
        $stmt->execute([$d['name'], $d['description'] ?? null]);
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare("UPDATE categories SET TenDM = ?, MoTa = ? WHERE MaDM = ?");
        $stmt->execute([$d['name'], $d['description'] ?? null, $id]);
    }

    public function delete(int $id): void
    {
        // Không cho xoá nếu còn sản phẩm thuộc danh mục
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE MaDM = ?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            return;
        }
        $this->db->prepare("DELETE FROM categories WHERE MaDM = ?")->execute([$id]);
    }
}
