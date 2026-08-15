<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Quản lý sản phẩm</h1></div>
        <a href="<?= url($base . '/form') ?>" class="btn btn-primary">+ Thêm sản phẩm</a>
    </div>
    <?php $adminActive='products'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>ID</th><th>Ảnh</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Kho</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><img src="<?= e($p['image']) ?>" style="width:44px;height:44px;border-radius:6px;object-fit:cover"></td>
                    <td style="white-space:normal;max-width:280px"><?= e($p['name']) ?></td>
                    <td><?= e($p['category']) ?></td>
                    <td><?= formatPrice($p['price']) ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td>
                        <a href="<?= url($base . '/form/' . (int)$p['id']) ?>" class="btn btn-outline" style="padding:5px 10px">Sửa</a>
                        <a href="<?= url($base . '/delete/' . (int)$p['id']) ?>" class="btn btn-outline" style="padding:5px 10px;color:#dc2626" onclick="return confirm('Xoá sản phẩm này?')">Xoá</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
