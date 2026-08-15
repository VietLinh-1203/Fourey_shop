<div class="container">
    <div class="page-head"><h1>Sửa thông tin cá nhân</h1></div>

    <form method="post" action="<?= url('account/update') ?>" style="max-width:640px">
        <div class="card">
            <div class="field">
                <label>Họ và tên *</label>
                <input type="text" name="name" value="<?= e($old['name'] ?? $user['name']) ?>">
                <?php if (!empty($errors['name'])): ?><div class="err"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Email</label>
                <input type="email" value="<?= e($user['email']) ?>" disabled>
                <small style="color:#6b7280">Email không thể thay đổi</small>
            </div>
            <div class="field">
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= e($old['phone'] ?? ($user['phone'] ?? '')) ?>">
                <?php if (!empty($errors['phone'])): ?><div class="err"><?= e($errors['phone']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Địa chỉ giao hàng mặc định</label>
                <textarea name="address" rows="3" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành"><?= e($old['address'] ?? ($user['address'] ?? '')) ?></textarea>
                <small style="color:#6b7280">Địa chỉ này sẽ được tự động điền khi bạn đặt hàng.</small>
            </div>

            <div style="display:flex;gap:10px;margin-top:16px">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                <a href="<?= url('account') ?>" class="btn btn-outline">Huỷ</a>
            </div>
        </div>
    </form>
</div>
