<div class="container">
    <div class="page-head"><h1><?= $policy ? 'Sửa chính sách' : 'Thêm chính sách' ?></h1></div>
    <?php $adminActive='policies'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <form method="post" action="<?= url($base . '/policySave') ?>" class="form-card" style="max-width:880px">
        <input type="hidden" name="id" value="<?= $policy['id'] ?? '' ?>">

        <div class="form-row">
            <label>Tiêu đề <span style="color:#dc2626">*</span></label>
            <input type="text" name="title" required value="<?= e($policy['title'] ?? '') ?>" placeholder="VD: Chính Sách Bảo Mật">
        </div>

        <div class="form-row">
            <label>Slug (URL) <span style="color:#dc2626">*</span></label>
            <input type="text" name="slug" required value="<?= e($policy['slug'] ?? '') ?>" placeholder="vd: bao-mat (không dấu, không khoảng trắng)">
            <small style="color:#6b7280">Đường dẫn truy cập: <?= e(BASE_URL) ?>/policies/show/<strong>slug</strong></small>
        </div>

        <div class="form-row">
            <label>Thứ tự hiển thị</label>
            <input type="number" name="sort_order" value="<?= (int)($policy['sort_order'] ?? 0) ?>" style="max-width:160px">
        </div>

        <div class="form-row">
            <label>Mô tả / Nội dung chính sách</label>
            <textarea name="description" rows="14" placeholder="Nhập nội dung chính sách. Mỗi dòng sẽ được giữ nguyên khi hiển thị."><?= e($policy['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <a href="<?= url($base . '/policies') ?>" class="btn btn-outline">Huỷ</a>
            <button class="btn btn-primary" type="submit">Lưu chính sách</button>
        </div>
    </form>
</div>
