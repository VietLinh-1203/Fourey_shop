<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Tài khoản của tôi</h1><p>Xin chào, <?= e($user['name']) ?>!</p></div>
        <a href="<?= url('auth/logout') ?>" class="btn btn-outline">Đăng xuất</a>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert-success" style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;padding:10px 14px;border-radius:8px;margin-bottom:16px">
            ✔ <?= e($success) ?>
        </div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:20px">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h2 style="margin:0">Thông tin cá nhân</h2>
            <a href="<?= url('account/edit') ?>" class="btn btn-outline">✎ Sửa thông tin</a>
        </div>
        <p style="font-size:14px;color:#374151;margin-top:14px"><strong>Họ tên:</strong> <?= e($user['name']) ?></p>
        <p style="font-size:14px;color:#374151"><strong>Email:</strong> <?= e($user['email']) ?></p>
        <p style="font-size:14px;color:#374151"><strong>Điện thoại:</strong> <?= e($user['phone'] ?: '—') ?></p>
        <p style="font-size:14px;color:#374151"><strong>Địa chỉ:</strong> <?= e($user['address'] ?? '') ?: '—' ?></p>
    </div>

    <div class="card">
        <h2>Lịch sử đơn hàng</h2>
        <?php if (empty($orders)): ?>
            <p style="color:#6b7280;font-size:14px">Bạn chưa có đơn hàng nào.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Mã đơn</th><th>Ngày</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td>#<?= (int)$o['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                            <td><?= formatPrice($o['total']) ?></td>
                            <td><span class="tag <?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
