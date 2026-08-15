<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Khách hàng: <?= e($customer['name']) ?></h1></div>
        <a href="<?= url($base . '/customers') ?>" class="btn btn-outline">← Danh sách</a>
    </div>
    <?php $adminActive='customers'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="admin-two-col">
        <div class="card">
            <h2>Thông tin tài khoản</h2>
            <table class="kv">
                <tr><td>Mã KH</td><td>#<?= (int)$customer['id'] ?></td></tr>
                <tr><td>Họ tên</td><td><?= e($customer['name']) ?></td></tr>
                <tr><td>Email</td><td><?= e($customer['email']) ?></td></tr>
                <tr><td>Điện thoại</td><td><?= e($customer['phone'] ?: '—') ?></td></tr>
                <tr><td>Địa chỉ</td><td><?= e($customer['address'] ?: '—') ?></td></tr>
                <tr><td>Vai trò</td><td><span class="tag"><?= e($customer['role']) ?></span></td></tr>
                <tr><td>Ngày tạo</td><td><?= e($customer['created_at'] ?? '—') ?></td></tr>
            </table>
            <?php if ($customer['role'] !== 'admin'): ?>
                <form method="post" action="<?= url($base . '/customerStatus') ?>" style="margin-top:14px">
                    <input type="hidden" name="id" value="<?= (int)$customer['id'] ?>">
                    <?php $isActive = (int)($customer['status'] ?? 1) === 1; ?>
                    <input type="hidden" name="status" value="<?= $isActive ? 0 : 1 ?>">
                    <button type="submit" class="btn <?= $isActive ? 'btn-outline' : 'btn-primary' ?>" style="<?= $isActive ? 'color:#dc2626' : '' ?>">
                        <?= $isActive ? '🔒 Khoá tài khoản' : '🔓 Mở khoá tài khoản' ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Lịch sử đơn hàng (<?= count($orders) ?>)</h2>
            <?php if (empty($orders)): ?>
                <p style="color:#6b7280;font-size:14px">Khách hàng chưa có đơn hàng nào.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Mã</th><th>Ngày</th><th>Tổng</th><th>Trạng thái</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?= (int)$o['id'] ?></td>
                                <td><?= e($o['created_at']) ?></td>
                                <td><?= formatPrice($o['total']) ?></td>
                                <td><span class="tag <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                                <td><a href="<?= url($base . '/order/' . (int)$o['id']) ?>" class="btn btn-outline" style="padding:4px 10px">Xem</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
