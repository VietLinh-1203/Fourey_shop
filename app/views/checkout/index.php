<?php $user = $profileUser ?? currentUser(); $ship = cartTotal() >= 500000 ? 0 : 30000; ?>
<div class="container">
    <div class="page-head"><h1>Đặt hàng</h1></div>

    <?php if (!empty($errors['stock'])): ?>
        <div class="alert-error" style="background:#fee2e2;color:#b91c1c;border:1px solid #fecaca;padding:12px 16px;border-radius:8px;margin-bottom:16px">
            ⚠ <?= e($errors['stock']) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('checkout/place') ?>">
        <div class="checkout-layout">
            <div>
                <div class="card" style="margin-bottom:16px">
                    <h2>Thông tin giao hàng</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label>Họ và tên *</label>
                            <input type="text" name="name" value="<?= e($old['customer_name'] ?? ($user['name'] ?? '')) ?>">
                            <?php if (!empty($errors['name'])): ?><div class="err"><?= e($errors['name']) ?></div><?php endif; ?>
                        </div>
                        <div class="field">
                            <label>Số điện thoại *</label>
                            <input type="text" name="phone" value="<?= e($old['customer_phone'] ?? ($user['phone'] ?? '')) ?>">
                            <?php if (!empty($errors['phone'])): ?><div class="err"><?= e($errors['phone']) ?></div><?php endif; ?>
                        </div>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= e($old['customer_email'] ?? ($user['email'] ?? '')) ?>">
                    </div>
                    <div class="field">
                        <label>Địa chỉ giao hàng *</label>
                        <input type="text" name="address" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" value="<?= e($old['address'] ?? ($user['address'] ?? '')) ?>">
                        <?php if (!empty($errors['address'])): ?><div class="err"><?= e($errors['address']) ?></div><?php endif; ?>
                    </div>
                    <div class="field">
                        <label>Ghi chú</label>
                        <textarea name="note" rows="3" placeholder="Ghi chú cho đơn hàng..."><?= e($old['note'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="card">
                    <h2>Phương thức thanh toán</h2>
                    <label class="pay-opt"><input type="radio" name="payment" value="cod" checked> 💵 Thanh toán khi nhận hàng (COD)</label>
                    <label class="pay-opt"><input type="radio" name="payment" value="bank"> 🏦 Chuyển khoản ngân hàng</label>
                </div>
            </div>

            <div class="summary">
                <h3>Đơn hàng của bạn</h3>
                <?php foreach ($cart as $item): ?>
                    <div class="summary-row">
                        <span><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></span>
                        <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row"><span>Phí vận chuyển</span><span><?= $ship ? formatPrice($ship) : 'Miễn phí' ?></span></div>
                <div class="summary-row total"><span>Tổng cộng</span><span><?= formatPrice(cartTotal() + $ship) ?></span></div>
                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:14px">Xác nhận đặt hàng</button>
            </div>
        </div>
    </form>
</div>
