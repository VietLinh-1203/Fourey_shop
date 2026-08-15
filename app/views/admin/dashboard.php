<div class="container">
    <div class="page-head"><h1>Bảng điều khiển</h1><p>Tổng quan cửa hàng FOUREYSHOP</p></div>
    <?php $adminActive='index'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="stat-grid">
        <div class="stat"><div class="label">Sản phẩm</div><div class="val"><?= (int)$totalProduct ?></div></div>
        <div class="stat"><div class="label">Đơn hàng</div><div class="val"><?= (int)$totalOrder ?></div></div>
        <div class="stat"><div class="label">Khách hàng</div><div class="val"><?= (int)$totalUser ?></div></div>
        <div class="stat"><div class="label">Doanh thu</div><div class="val orange"><?= formatPrice($revenue) ?></div></div>
    </div>

    <div class="card">
        <h2>Đơn hàng gần đây</h2>
        <?php if (empty($recentOrders)): ?>
            <p style="color:#6b7280;font-size:14px">Chưa có đơn hàng.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Mã</th><th>Khách hàng</th><th>SĐT</th><th>Tổng</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td>#<?= (int)$o['id'] ?></td>
                            <td><?= e($o['customer_name']) ?></td>
                            <td><?= e($o['customer_phone']) ?></td>
                            <td><?= formatPrice($o['total']) ?></td>
                            <td><span class="tag <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                            <td><a href="<?= url($base . '/order/' . (int)$o['id']) ?>" class="btn btn-outline" style="padding:5px 12px">Xem</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
