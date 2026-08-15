<div class="container">
    <div class="card" style="max-width:640px;margin:40px auto;text-align:center">
        <div style="font-size:64px">✅</div>
        <h1 style="font-size:26px;margin:10px 0">Đặt hàng thành công!</h1>
        <p style="color:#6b7280">Cảm ơn bạn đã mua hàng tại FOUREYSHOP. Mã đơn hàng của bạn là <strong>#<?= (int)$order['id'] ?></strong>.</p>

        <div class="table-wrap" style="margin:20px 0;text-align:left">
            <table class="data">
                <thead><tr><th>Sản phẩm</th><th>SL</th><th>Thành tiền</th></tr></thead>
                <tbody>
                <?php foreach ($order['items'] as $it): ?>
                    <tr>
                        <td><?= e($it['product_name']) ?></td>
                        <td><?= (int)$it['quantity'] ?></td>
                        <td><?= formatPrice($it['price'] * $it['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><td colspan="2" style="text-align:right;font-weight:700">Tổng cộng</td>
                        <td style="font-weight:800;color:#ff6b00"><?= formatPrice($order['total']) ?></td></tr>
                </tfoot>
            </table>
        </div>

        <p style="color:#374151;font-size:14px">Người nhận: <strong><?= e($order['customer_name']) ?></strong> — <?= e($order['customer_phone']) ?><br>
        Địa chỉ: <?= e($order['address']) ?></p>

        <div style="margin-top:20px;display:flex;gap:10px;justify-content:center">
            <a href="<?= url('') ?>" class="btn btn-outline">Về trang chủ</a>
            <a href="<?= url('products') ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>

        <div style="margin-top:14px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
            <a href="<?= url('checkout/quote/' . (int)$order['id']) ?>" target="_blank" class="btn btn-outline">🧾 Bảng báo giá sản phẩm</a>
            <a href="<?= url('checkout/warranty/' . (int)$order['id']) ?>" target="_blank" class="btn btn-outline">🛡 Phiếu bảo hành</a>
        </div>
        <p style="color:#6b7280;font-size:13px;margin-top:8px">Bạn có thể mở từng phiếu và bấm <strong>In phiếu</strong> để in trực tiếp.</p>
    </div>
</div>
