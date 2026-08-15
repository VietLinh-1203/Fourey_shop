<?php $p = $product ?? null; ?>
<div class="container">
    <div class="page-head"><h1><?= $p ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1></div>
    <div class="admin-tabs">
        <a href="<?= url($base) ?>">Tổng quan</a>
        <a href="<?= url($base . '/products') ?>" class="active">Sản phẩm</a>
        <a href="<?= url($base . '/orders') ?>">Đơn hàng</a>
    </div>

    <form method="post" action="<?= url($base . '/save') ?>" class="card" style="max-width:760px">
        <?php if ($p): ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><?php endif; ?>
        <div class="field">
            <label>Tên sản phẩm *</label>
            <input type="text" name="name" value="<?= e($p['name'] ?? '') ?>" required>
        </div>
        <div class="form-grid">
            <div class="field">
                <label>Slug (để trống sẽ tự tạo)</label>
                <input type="text" name="slug" value="<?= e($p['slug'] ?? '') ?>">
            </div>
            <div class="field">
                <label>Thương hiệu</label>
                <input type="text" name="brand" list="brand-list" value="<?= e($p['brand'] ?? '') ?>" placeholder="VD: ASUS, MSI, Intel, Corsair...">
                <datalist id="brand-list">
                    <?php foreach (($brandList ?? []) as $b): ?><option value="<?= e($b) ?>"><?php endforeach; ?>
                </datalist>
                <small style="color:#6b7280">Dùng cho bộ lọc "Thương hiệu" ở trang Sản phẩm.</small>
            </div>
        </div>
        <div class="form-grid">
            <div class="field">
                <label>Danh mục *</label>
                <select name="category" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['slug']) ?>" <?= ($p['category'] ?? '') === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Số lượng kho</label>
                <input type="number" name="stock" value="<?= e($p['stock'] ?? 0) ?>">
            </div>
        </div>
        <div class="form-grid">
            <div class="field">
                <label>Giá bán (đ) *</label>
                <input type="number" name="price" value="<?= e($p['price'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label>Giá gốc (đ)</label>
                <input type="number" name="original_price" value="<?= e($p['original_price'] ?? '') ?>">
            </div>
        </div>
        <div class="field">
            <label>Link ảnh</label>
            <input type="text" name="image" value="<?= e($p['image'] ?? '') ?>" placeholder="https://...">
        </div>
        <div class="field">
            <label>Mô tả</label>
            <textarea name="description" rows="4"><?= e($p['description'] ?? '') ?></textarea>
        </div>
        <div class="field" style="display:flex;gap:20px">
            <label style="font-weight:400"><input type="checkbox" name="is_new" <?= !empty($p['is_new']) ? 'checked' : '' ?>> Sản phẩm mới</label>
            <label style="font-weight:400"><input type="checkbox" name="is_bestseller" <?= !empty($p['is_bestseller']) ? 'checked' : '' ?>> Bán chạy</label>
            <label style="font-weight:400"><input type="checkbox" name="is_sale" <?= !empty($p['is_sale']) ? 'checked' : '' ?>> Khuyến mãi</label>
        </div>
        <div style="display:flex;gap:10px">
            <button type="submit" class="btn btn-primary btn-lg">Lưu</button>
            <a href="<?= url($base . '/products') ?>" class="btn btn-outline btn-lg">Huỷ</a>
        </div>
    </form>
</div>
