<div class="auth-wrap">
    <h1>Đăng nhập</h1>
    <p class="sub">Chào mừng bạn quay lại FOUREYSHOP</p>

    <?php if (!empty($error)): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="<?= url('auth/doLogin') ?>">
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
        </div>
        <div class="field">
            <label>Mật khẩu</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Đăng nhập</button>
    </form>

    <p class="auth-foot">Chưa có tài khoản? <a href="<?= url('auth/register') ?>">Đăng ký ngay</a></p>
</div>
