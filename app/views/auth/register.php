<div class="auth-wrap">
    <h1>Đăng ký</h1>
    <p class="sub">Tạo tài khoản FOUREYSHOP mới</p>

    <form method="post" action="<?= url('auth/doRegister') ?>">
        <div class="field">
            <label>Họ và tên</label>
            <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>">
            <?php if (!empty($errors['name'])): ?><div class="err"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>">
            <?php if (!empty($errors['email'])): ?><div class="err"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?= e($old['phone'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Mật khẩu</label>
            <input type="password" name="password">
            <?php if (!empty($errors['password'])): ?><div class="err"><?= e($errors['password']) ?></div><?php endif; ?>
        </div>
        <div class="field">
            <label>Nhập lại mật khẩu</label>
            <input type="password" name="confirm">
            <?php if (!empty($errors['confirm'])): ?><div class="err"><?= e($errors['confirm']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Đăng ký</button>
    </form>

    <p class="auth-foot">Đã có tài khoản? <a href="<?= url('auth/login') ?>">Đăng nhập</a></p>
</div>
