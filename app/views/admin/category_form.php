<div class="container">
    <div class="page-head"><h1><?= e($pageTitle) ?></h1></div>
    <?php $adminActive='categories'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="card" style="max-width:640px">
        <form method="post" action="<?= url($base . '/categorySave') ?>">
            <?php if ($category): ?>
                <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Tên danh mục *</label>
                <input type="text" name="name" required value="<?= e($category['name'] ?? '') ?>" placeholder="VD: Card đồ họa">
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" rows="4" placeholder="Mô tả ngắn về danh mục"><?= e($category['description'] ?? '') ?></textarea>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">💾 Lưu danh mục</button>
                <a href="<?= url($base . '/categories') ?>" class="btn btn-outline">Huỷ</a>
            </div>
        </form>
    </div>
</div>
