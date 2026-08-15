<?php
// Model Chính sách - bảng `policies`
class Policy
{
    private $db;
    public function __construct() { $this->db = Database::pdo(); }

    private function hydrate(array $r): array
    {
        return [
            'id'          => (int)$r['id'],
            'slug'        => $r['slug'],
            'title'       => $r['title'],
            'description' => $r['description'] ?? '',
            'sort_order'  => (int)($r['sort_order'] ?? 0),
            'updated_at'  => $r['updated_at'] ?? null,
        ];
    }

    public function all(): array
    {
        $sql = "SELECT MaCS AS id, Slug AS slug, TenCS AS title, MoTa AS description,
                       ThuTu AS sort_order, NgayCN AS updated_at
                FROM policies ORDER BY ThuTu ASC, MaCS ASC";
        $rows = $this->db->query($sql)->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT MaCS AS id, Slug AS slug, TenCS AS title, MoTa AS description,
                                           ThuTu AS sort_order, NgayCN AS updated_at
                                    FROM policies WHERE MaCS = ?");
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        return $r ? $this->hydrate($r) : null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT MaCS AS id, Slug AS slug, TenCS AS title, MoTa AS description,
                                           ThuTu AS sort_order, NgayCN AS updated_at
                                    FROM policies WHERE Slug = ?");
        $stmt->execute([$slug]);
        $r = $stmt->fetch();
        return $r ? $this->hydrate($r) : null;
    }

    public function create(array $d): void
    {
        $stmt = $this->db->prepare("INSERT INTO policies (Slug, TenCS, MoTa, ThuTu) VALUES (?, ?, ?, ?)");
        $stmt->execute([$d['slug'], $d['title'], $d['description'] ?? '', (int)($d['sort_order'] ?? 0)]);
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare("UPDATE policies SET Slug = ?, TenCS = ?, MoTa = ?, ThuTu = ? WHERE MaCS = ?");
        $stmt->execute([$d['slug'], $d['title'], $d['description'] ?? '', (int)($d['sort_order'] ?? 0), $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM policies WHERE MaCS = ?")->execute([$id]);
    }
}
