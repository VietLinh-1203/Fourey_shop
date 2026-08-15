<div class="container">
    <div class="page-head"><h1>Giỏ hàng</h1></div>

    <?php if (empty($cart)): ?>
        <div class="empty">
            <div class="ico">🛒</div>
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="<?= url('products') ?>" class="btn btn-primary" style="margin-top:16px">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-list">
                <?php foreach ($cart as $item): ?>
                    <div class="cart-item">
                        <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>">
                        <div class="ci-info">
                            <a href="<?= url('products/show/' . $item['slug']) ?>" class="ci-name"><?= e($item['name']) ?></a>
                            <div class="ci-price"><?= formatPrice($item['price']) ?></div>
                        </div>
                        <select data-cart-qty="<?= (int)$item['id'] ?>" style="padding:8px;border:1px solid #e5e7eb;border-radius:8px">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>" <?= $i === (int)$item['quantity'] ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                        <div style="width:120px;text-align:right;font-weight:700;color:#111827">
                            <?= formatPrice($item['price'] * $item['quantity']) ?>
                        </div>
                        <a href="<?= url('cart/remove/' . (int)$item['id']) ?>" class="remove">✖ Xoá</a>
                    </div>
                <?php endforeach; ?>
                <div style="padding:14px 16px;display:flex;justify-content:space-between">
                    <a href="<?= url('products') ?>" class="btn btn-outline">← Tiếp tục mua sắm</a>
                    <a href="<?= url('cart/clear') ?>" class="btn btn-outline">Xoá tất cả</a>
                </div>
            </div>

            <div class="summary">
                <h3>Tóm tắt đơn hàng</h3>
                <div class="summary-row"><span>Tạm tính</span><span><?= formatPrice(cartTotal()) ?></span></div>
                <div class="summary-row"><span>Phí vận chuyển</span><span><?= cartTotal() >= 500000 ? 'Miễn phí' : formatPrice(30000) ?></span></div>
                <div class="summary-row total">
                    <span>Tổng cộng</span>
                    <span><?= formatPrice(cartTotal() + (cartTotal() >= 500000 ? 0 : 30000)) ?></span>
                </div>
                <a href="<?= url('checkout') ?>" class="btn btn-primary btn-block btn-lg" style="margin-top:14px">Tiến hành đặt hàng →</a>
            </div>
        </div>
    <?php endif; ?>
</div>
