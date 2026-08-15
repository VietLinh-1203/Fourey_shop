<div class="container">
    <div class="page-head"><h1>Quản lý khách hàng</h1><p>Danh sách tài khoản và thống kê mua hàng.</p></div>
    <?php $adminActive='customers'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Vai trò</th><th>Số đơn</th><th>Tổng chi tiêu</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($customers as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><strong><?= e($u['name']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['phone'] ?: '—') ?></td>
                    <td><span class="tag <?= $u['role']==='admin'?'completed':'' ?>"><?= e($u['role']) ?></span></td>
                    <td><?= (int)$u['order_count'] ?></td>
                    <td><?= formatPrice($u['total_spent']) ?></td>
                    <td>
                        <?php if ((int)($u['status'] ?? 1) === 1): ?>
                            <span class="tag completed">Hoạt động</span>
                        <?php else: ?>
                            <span class="tag cancelled">Đã khoá</span>
                        <?php endif; ?>
                    </td>
                    <td><a href="<?= url($base . '/customer/' . (int)$u['id']) ?>" class="btn btn-outline" style="padding:5px 12px">Xem</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
