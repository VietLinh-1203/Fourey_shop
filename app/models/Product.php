<?php
// Model Sản phẩm - ánh xạ bảng `products`
// (MaSP, MaDM, TenSP, Gia, SoLuongTon, MoTa, HinhAnh, TrangThai)
class Product
{
    private $db;
    public function __construct() { $this->db = Database::pdo(); }

    // Câu SELECT chuẩn: đổi tên cột tiếng Việt -> khoá tiếng Anh app đang dùng
    private const SELECT = "SELECT
        MaSP AS id,
        MaDM AS category,
        TenSP AS name,
        Gia AS price,
        SoLuongTon AS stock,
        MoTa AS description,
        HinhAnh AS image,
        TrangThai AS status,
        COALESCE(ThuongHieu,'') AS brand
      FROM products";

    // Bổ sung các khoá mà giao diện cần nhưng schema không có
    private function hydrate(array $row): array
    {
        $row['slug']           = (string)$row['id'];
        $row['brand']          = $row['brand'] ?? '';
        $row['original_price'] = null;
        $row['rating']         = 5;
        $row['reviews']        = 0;
        $row['is_new']         = 0;
        $row['is_bestseller']  = 0;
        $row['is_sale']        = 0;
        $row['specs']          = [];
        $row['images']         = [$row['image']];
        return $row;
    }

    public function all(): array
    {
        $rows = $this->db->query(self::SELECT . " ORDER BY MaSP ASC")->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE MaSP = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    // slug chính là mã sản phẩm
    public function findBySlug(string $slug): ?array
    {
        return $this->find((int)$slug);
    }

    // Bộ lọc danh sách
    public function filter(array $opts): array
    {
        $where = [];
        $args  = [];
        if (!empty($opts['category']) && is_numeric($opts['category'])) {
            $where[] = 'MaDM = ?';
            $args[]  = (int)$opts['category'];
        }
        if (!empty($opts['brand'])) {
            $where[] = 'ThuongHieu = ?';
            $args[]  = $opts['brand'];
        }
        if (!empty($opts['q'])) {
            $where[] = '(TenSP LIKE ? OR ThuongHieu LIKE ?)';
            $args[]  = '%' . $opts['q'] . '%';
            $args[]  = '%' . $opts['q'] . '%';
        }
        $sql = self::SELECT;
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);

        switch ($opts['sort'] ?? '') {
            case 'price-asc':  $sql .= ' ORDER BY Gia ASC'; break;
            case 'price-desc': $sql .= ' ORDER BY Gia DESC'; break;
            default:           $sql .= ' ORDER BY MaSP ASC';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function byFlag(string $flag, int $limit = 8): array
    {
        $stmt = $this->db->prepare(self::SELECT . " ORDER BY MaSP DESC LIMIT $limit");
        $stmt->execute();
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function featured(int $limit = 8): array
    {
        $stmt = $this->db->prepare(self::SELECT . " ORDER BY MaSP DESC LIMIT $limit");
        $stmt->execute();
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function related(array $product, int $limit = 4): array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE MaDM = ? AND MaSP <> ? ORDER BY MaSP DESC LIMIT $limit");
        $stmt->execute([$product['category'], $product['id']]);
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    // Lấy danh sách thương hiệu (tuỳ chọn lọc theo danh mục) để dựng bộ lọc
    public function brands(?int $categoryId = null): array
    {
        if ($categoryId) {
            $stmt = $this->db->prepare("SELECT DISTINCT ThuongHieu FROM products WHERE ThuongHieu IS NOT NULL AND ThuongHieu <> '' AND MaDM = ? ORDER BY ThuongHieu ASC");
            $stmt->execute([$categoryId]);
        } else {
            $stmt = $this->db->query("SELECT DISTINCT ThuongHieu FROM products WHERE ThuongHieu IS NOT NULL AND ThuongHieu <> '' ORDER BY ThuongHieu ASC");
        }
        return array_map(fn($r) => $r['ThuongHieu'], $stmt->fetchAll());
    }

    // ---- Admin CRUD ----
    public function create(array $d): void
    {
        $sql = "INSERT INTO products (TenSP, MaDM, ThuongHieu, Gia, SoLuongTon, MoTa, HinhAnh, TrangThai)
                VALUES (?,?,?,?,?,?,?, 'active')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['name'],
            (int)$d['category'],
            $d['brand'] ?? '',
            $d['price'],
            (int)($d['stock'] ?? 0),
            $d['description'],
            $d['image'],
        ]);
    }

    public function update(int $id, array $d): void
    {
        $sql = "UPDATE products
                SET TenSP=?, MaDM=?, ThuongHieu=?, Gia=?, SoLuongTon=?, MoTa=?, HinhAnh=?
                WHERE MaSP=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['name'],
            (int)$d['category'],
            $d['brand'] ?? '',
            $d['price'],
            (int)($d['stock'] ?? 0),
            $d['description'],
            $d['image'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM products WHERE MaSP = ?")->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
}
