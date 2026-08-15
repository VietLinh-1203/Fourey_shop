<?php $statuses = ['pending'=>'Chờ xử lý','paid'=>'Đã thanh toán','shipped'=>'Đang giao','completed'=>'Hoàn thành','cancelled'=>'Đã huỷ']; ?>
<div class="container">
    <div class="page-head"><h1>Đơn hàng #<?= (int)$order['id'] ?></h1></div>
    <div class="admin-tabs">
        <a href="<?= url($base) ?>">Tổng quan</a>
        <a href="<?= url($base . '/products') ?>">Sản phẩm</a>
        <a href="<?= url($base . '/orders') ?>" class="active">Đơn hàng</a>
    </div>

    <div class="checkout-layout">
        <div class="card">
            <h2>Sản phẩm</h2>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>Tên</th><th>Giá</th><th>SL</th><th>Thành tiền</th></tr></thead>
                    <tbody>
                    <?php foreach ($order['items'] as $it): ?>
                        <tr>
                            <td style="white-space:normal"><?= e($it['product_name']) ?></td>
                            <td><?= formatPrice($it['price']) ?></td>
                            <td><?= (int)$it['quantity'] ?></td>
                            <td><?= formatPrice($it['price'] * $it['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr><td colspan="3" style="text-align:right;font-weight:700">Tổng</td><td style="font-weight:800;color:#ff6b00"><?= formatPrice($order['total']) ?></td></tr></tfoot>
                </table>
            </div>
        </div>

        <div>
            <div class="card" style="margin-bottom:16px">
                <h2>Khách hàng</h2>
                <p style="font-size:14px"><strong>Họ tên:</strong> <?= e($order['customer_name']) ?></p>
                <p style="font-size:14px"><strong>SĐT:</strong> <?= e($order['customer_phone']) ?></p>
                <p style="font-size:14px"><strong>Email:</strong> <?= e($order['customer_email'] ?: '—') ?></p>
                <p style="font-size:14px"><strong>Địa chỉ:</strong> <?= e($order['address']) ?></p>
                <p style="font-size:14px"><strong>Ghi chú:</strong> <?= e($order['note'] ?: '—') ?></p>
                <p style="font-size:14px"><strong>Thanh toán:</strong> <?= strtoupper(e($order['payment_method'])) ?></p>
            </div>
            <div class="card">
                <h2>Cập nhật trạng thái</h2>
                <form method="post" action="<?= url($base . '/updateStatus') ?>">
                    <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                    <div class="field">
                        <select name="status">
                            <?php foreach ($statuses as $k => $label): ?>
                                <option value="<?= $k ?>" <?= $order['status'] === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>
