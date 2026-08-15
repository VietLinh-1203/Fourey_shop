<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Quản lý danh mục</h1></div>
        <a href="<?= url($base . '/categoryForm') ?>" class="btn btn-primary">+ Thêm danh mục</a>
    </div>
    <?php $adminActive='categories'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>ID</th><th>Tên danh mục</th><th>Mô tả</th><th>Số sản phẩm</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php foreach ($categoryList as $c): ?>
                <tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td style="white-space:normal;max-width:340px;color:#6b7280"><?= e($c['description'] ?: '—') ?></td>
                    <td><span class="tag"><?= (int)$c['product_count'] ?> SP</span></td>
                    <td>
                        <a href="<?= url($base . '/categoryForm/' . (int)$c['id']) ?>" class="btn btn-outline" style="padding:5px 10px">Sửa</a>
                        <?php if ((int)$c['product_count'] === 0): ?>
                            <a href="<?= url($base . '/categoryDelete/' . (int)$c['id']) ?>" class="btn btn-outline" style="padding:5px 10px;color:#dc2626" onclick="return confirm('Xoá danh mục này?')">Xoá</a>
                        <?php else: ?>
                            <span style="font-size:12px;color:#9ca3af">Còn sản phẩm</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
