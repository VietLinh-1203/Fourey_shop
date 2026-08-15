<?php
// Model Đơn hàng - ánh xạ bảng `orders` & `order_details`
// orders(MaDH, MaTK, TongTien, TrangThai, DiaChiNhan, NgayDat)
// order_details(MaDH, MaSP, SoLuong, DonGia, ThanhTien)
class Order
{
    private $db;
    public function __construct() { $this->db = Database::pdo(); }

    // Thông tin khách hàng lấy từ bảng users qua MaTK
    private const SELECT = "SELECT
        o.MaDH AS id,
        o.MaTK AS user_id,
        o.TongTien AS total,
        o.TrangThai AS status,
        o.DiaChiNhan AS address,
        o.NgayDat AS created_at,
        u.HoTen AS customer_name,
        u.SoDienThoai AS customer_phone,
        u.Email AS customer_email
      FROM orders o
      LEFT JOIN users u ON o.MaTK = u.MaTK";

    private function hydrate(array $row): array
    {
        $row['note']           = '';
        $row['payment_method'] = 'cod';
        return $row;
    }

    // Tạo đơn + chi tiết trong 1 transaction
    public function create(array $order, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO orders (MaTK, TongTien, TrangThai, DiaChiNhan, NgayDat)
                 VALUES (?,?, 'pending', ?, NOW())"
            );
            $stmt->execute([
                $order['user_id'] ?: null,
                $order['total'],
                $order['address'],
            ]);
            $orderId = (int)$this->db->lastInsertId();

            // Lưu ý: cột giá trong order_details theo schema là `DongGia`
            $itemStmt = $this->db->prepare(
                "INSERT INTO order_details (MaDH, MaSP, SoLuong, DongGia, ThanhTien)
                 VALUES (?,?,?,?,?)"
            );
            // Trừ tồn kho an toàn: chỉ trừ khi còn đủ hàng (tránh bán âm/oversell)
            $stockStmt = $this->db->prepare(
                "UPDATE products SET SoLuongTon = SoLuongTon - ?
                 WHERE MaSP = ? AND SoLuongTon >= ?"
            );
            foreach ($items as $it) {
                $qty = (int)$it['quantity'];
                $itemStmt->execute([
                    $orderId,
                    $it['id'],
                    $qty,
                    $it['price'],
                    (int)$it['price'] * $qty,
                ]);

                $stockStmt->execute([$qty, $it['id'], $qty]);
                if ($stockStmt->rowCount() === 0) {
                    // Không đủ tồn kho -> huỷ toàn bộ giao dịch
                    throw new RuntimeException('OUT_OF_STOCK:' . $it['id']);
                }
            }
            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE o.MaDH = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return null;
        $row = $this->hydrate($row);

        $items = $this->db->prepare(
            "SELECT od.MaSP AS product_id,
                    od.SoLuong AS quantity,
                    od.DongGia AS price,
                    p.TenSP AS product_name
             FROM order_details od
             LEFT JOIN products p ON od.MaSP = p.MaSP
             WHERE od.MaDH = ?"
        );
        $items->execute([$id]);
        $row['items'] = $items->fetchAll();
        return $row;
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare(self::SELECT . " WHERE o.MaTK = ? ORDER BY o.MaDH DESC");
        $stmt->execute([$userId]);
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function all(): array
    {
        $rows = $this->db->query(self::SELECT . " ORDER BY o.MaDH DESC")->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function updateStatus(int $id, string $status): void
    {
        // Lấy trạng thái hiện tại để xử lý hoàn/trừ tồn kho cho đúng thực tế
        $cur = $this->db->prepare("SELECT TrangThai FROM orders WHERE MaDH = ?");
        $cur->execute([$id]);
        $old = $cur->fetchColumn();

        $this->db->beginTransaction();
        try {
            $this->db->prepare("UPDATE orders SET TrangThai = ? WHERE MaDH = ?")
                     ->execute([$status, $id]);

            // Huỷ đơn -> hoàn lại tồn kho
            if ($status === 'cancelled' && $old !== 'cancelled') {
                $this->adjustStock($id, +1);
            }
            // Mở lại đơn đã huỷ -> trừ tồn kho trở lại
            elseif ($old === 'cancelled' && $status !== 'cancelled') {
                $this->adjustStock($id, -1);
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Cộng (+1) hoặc trừ (-1) tồn kho theo chi tiết đơn hàng
    private function adjustStock(int $orderId, int $sign): void
    {
        $rows = $this->db->prepare(
            "SELECT MaSP, SoLuong FROM order_details WHERE MaDH = ? AND MaSP IS NOT NULL"
        );
        $rows->execute([$orderId]);
        $upd = $this->db->prepare(
            "UPDATE products SET SoLuongTon = SoLuongTon + ? WHERE MaSP = ?"
        );
        foreach ($rows->fetchAll() as $r) {
            $upd->execute([$sign * (int)$r['SoLuong'], (int)$r['MaSP']]);
        }
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function revenue(): int
    {
        return (int)$this->db->query(
            "SELECT COALESCE(SUM(TongTien),0) FROM orders WHERE TrangThai <> 'cancelled'"
        )->fetchColumn();
    }

    // ============ THỐNG KÊ DOANH THU ============

    // Tổng quan: doanh thu, số đơn, AOV, đơn theo trạng thái
    public function summary(): array
    {
        $row = $this->db->query(
            "SELECT
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN TrangThai <> 'cancelled' THEN TongTien ELSE 0 END),0) AS revenue,
                SUM(TrangThai = 'completed') AS completed_orders,
                SUM(TrangThai = 'cancelled') AS cancelled_orders,
                SUM(TrangThai = 'pending')   AS pending_orders
             FROM orders"
        )->fetch();

        $valid = (int)$row['total_orders'] - (int)$row['cancelled_orders'];
        $row['avg_order_value'] = $valid > 0 ? (int)round($row['revenue'] / $valid) : 0;
        return $row;
    }

    // Doanh thu theo tháng trong 1 năm (mặc định năm hiện tại)
    public function revenueByMonth(?int $year = null): array
    {
        $year = $year ?: (int)date('Y');
        $stmt = $this->db->prepare(
            "SELECT MONTH(NgayDat) AS m,
                    COALESCE(SUM(TongTien),0) AS revenue,
                    COUNT(*) AS orders
             FROM orders
             WHERE TrangThai <> 'cancelled' AND YEAR(NgayDat) = ?
             GROUP BY MONTH(NgayDat)"
        );
        $stmt->execute([$year]);
        $byMonth = [];
        foreach ($stmt->fetchAll() as $r) {
            $byMonth[(int)$r['m']] = $r;
        }
        // Lấp đủ 12 tháng
        $result = [];
        for ($m = 1; $m <= 12; $m++) {
            $result[] = [
                'month'   => $m,
                'label'   => 'Tháng ' . $m,
                'revenue' => (int)($byMonth[$m]['revenue'] ?? 0),
                'orders'  => (int)($byMonth[$m]['orders'] ?? 0),
            ];
        }
        return $result;
    }

    // Các năm có dữ liệu đơn hàng
    public function years(): array
    {
        $rows = $this->db->query(
            "SELECT DISTINCT YEAR(NgayDat) AS y FROM orders ORDER BY y DESC"
        )->fetchAll();
        $years = array_map(fn($r) => (int)$r['y'], $rows);
        if (!in_array((int)date('Y'), $years)) array_unshift($years, (int)date('Y'));
        return $years;
    }

    // Doanh thu theo danh mục
    public function revenueByCategory(): array
    {
        return $this->db->query(
            "SELECT c.TenDM AS category,
                    COALESCE(SUM(od.ThanhTien),0) AS revenue,
                    COALESCE(SUM(od.SoLuong),0) AS quantity
             FROM order_details od
             JOIN orders o   ON o.MaDH = od.MaDH AND o.TrangThai <> 'cancelled'
             JOIN products p ON p.MaSP = od.MaSP
             JOIN categories c ON c.MaDM = p.MaDM
             GROUP BY c.MaDM, c.TenDM
             ORDER BY revenue DESC"
        )->fetchAll();
    }

    // Sản phẩm bán chạy
    public function topProducts(int $limit = 10): array
    {
        $limit = max(1, (int)$limit);
        return $this->db->query(
            "SELECT p.TenSP AS name,
                    COALESCE(SUM(od.SoLuong),0) AS quantity,
                    COALESCE(SUM(od.ThanhTien),0) AS revenue
             FROM order_details od
             JOIN orders o   ON o.MaDH = od.MaDH AND o.TrangThai <> 'cancelled'
             JOIN products p ON p.MaSP = od.MaSP
             GROUP BY p.MaSP, p.TenSP
             ORDER BY quantity DESC
             LIMIT $limit"
        )->fetchAll();
    }

}
