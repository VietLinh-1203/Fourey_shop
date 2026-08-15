<div class="container">
    <div class="page-head"><h1>Quản lý đơn hàng</h1></div>
    <?php $adminActive='orders'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Mã</th><th>Khách hàng</th><th>SĐT</th><th>Ngày</th><th>Tổng</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= (int)$o['id'] ?></td>
                    <td><?= e($o['customer_name']) ?></td>
                    <td><?= e($o['customer_phone']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                    <td><?= formatPrice($o['total']) ?></td>
                    <td><?= strtoupper(e($o['payment_method'])) ?></td>
                    <td><span class="tag <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                    <td><a href="<?= url($base . '/order/' . (int)$o['id']) ?>" class="btn btn-outline" style="padding:5px 12px">Chi tiết</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?><tr><td colspan="8" style="text-align:center;color:#6b7280">Chưa có đơn hàng.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
