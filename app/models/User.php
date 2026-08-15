<?php
// Model Người dùng - ánh xạ bảng `users`
// (MaTK, HoTen, Email, MatKhau, SoDienThoai, VaiTro, DiaChi, TrangThai, NgayTao)
class User
{
    private $db;
    public function __construct() { $this->db = Database::pdo(); }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT MaTK AS id, HoTen AS name, Email AS email,
                       MatKhau AS password, SoDienThoai AS phone,
                       VaiTro AS role, DiaChi AS address
                FROM users WHERE Email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT MaTK AS id, HoTen AS name, Email AS email,
                       SoDienThoai AS phone, VaiTro AS role, DiaChi AS address,
                       TrangThai AS status, NgayTao AS created_at
                FROM users WHERE MaTK = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $d): int
    {
        $sql = "INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai, VaiTro)
                VALUES (?,?,?,?, 'customer')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['name'],
            $d['email'],
            password_hash($d['password'], PASSWORD_BCRYPT),
            $d['phone'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Cập nhật thông tin cá nhân (do người dùng tự sửa)
    public function updateProfile(int $id, array $d): void
    {
        $sql = "UPDATE users SET HoTen = ?, SoDienThoai = ?, DiaChi = ? WHERE MaTK = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $d['name'],
            $d['phone'] ?? null,
            $d['address'] ?? null,
            $id,
        ]);
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }

    // Chỉ khách hàng (không tính tài khoản quản trị)
    public function countCustomers(): int
    {
        return (int)$this->db->query(
            "SELECT COUNT(*) FROM users WHERE VaiTro = 'customer'"
        )->fetchColumn();
    }

    public function all(): array
    {
        $sql = "SELECT MaTK AS id, HoTen AS name, Email AS email,
                       SoDienThoai AS phone, VaiTro AS role
                FROM users ORDER BY MaTK DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // Danh sách khách hàng kèm thống kê đơn hàng (cho trang quản trị)
    public function allWithStats(): array
    {
        $sql = "SELECT u.MaTK AS id, u.HoTen AS name, u.Email AS email,
                       u.SoDienThoai AS phone, u.VaiTro AS role,
                       u.TrangThai AS status, u.NgayTao AS created_at,
                       COUNT(o.MaDH) AS order_count,
                       COALESCE(SUM(CASE WHEN o.TrangThai <> 'cancelled' THEN o.TongTien ELSE 0 END),0) AS total_spent
                FROM users u
                LEFT JOIN orders o ON o.MaTK = u.MaTK
                GROUP BY u.MaTK, u.HoTen, u.Email, u.SoDienThoai, u.VaiTro, u.TrangThai, u.NgayTao
                ORDER BY u.MaTK DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function setStatus(int $id, int $status): void
    {
        $this->db->prepare("UPDATE users SET TrangThai = ? WHERE MaTK = ?")
                 ->execute([$status, $id]);
    }
}
