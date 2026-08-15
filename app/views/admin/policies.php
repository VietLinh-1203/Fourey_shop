<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:center">
        <div><h1>Quản lý chính sách</h1></div>
        <a href="<?= url($base . '/policyForm') ?>" class="btn btn-primary">+ Thêm chính sách</a>
    </div>
    <?php $adminActive='policies'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>ID</th><th>Thứ tự</th><th>Tiêu đề</th><th>Slug</th><th>Mô tả</th><th>Cập nhật</th><th>Thao tác</th></tr></thead>
            <tbody>
            <?php foreach ($policies as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= (int)$p['sort_order'] ?></td>
                    <td><strong><?= e($p['title']) ?></strong></td>
                    <td><code><?= e($p['slug']) ?></code></td>
                    <td style="white-space:normal;max-width:380px;color:#6b7280">
                        <?= e(mb_strimwidth($p['description'] ?? '', 0, 120, '…', 'UTF-8')) ?>
                    </td>
                    <td style="color:#6b7280;font-size:12px"><?= e($p['updated_at'] ?? '') ?></td>
                    <td>
                        <a href="<?= url($base . '/policyForm/' . (int)$p['id']) ?>" class="btn btn-outline" style="padding:5px 10px">Sửa</a>
                        <a href="<?= url($base . '/policyDelete/' . (int)$p['id']) ?>" class="btn btn-outline" style="padding:5px 10px;color:#dc2626" onclick="return confirm('Xoá chính sách này?')">Xoá</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($policies)): ?>
                <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:20px">Chưa có chính sách nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
