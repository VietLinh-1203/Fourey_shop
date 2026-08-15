<div class="container" style="padding:24px 0 48px">
    <div class="page-head"><h1>Chính sách</h1>
        <p style="color:#6b7280">Tổng hợp các chính sách của FOUREYSHOP. Nhấn vào từng mục để xem chi tiết.</p>
    </div>

    <div class="policy-accordion" style="display:flex;flex-direction:column;gap:12px;margin-top:16px">
        <?php foreach ($policies as $p): ?>
            <details style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px 18px">
                <summary style="cursor:pointer;font-weight:600;font-size:16px;display:flex;justify-content:space-between;align-items:center;list-style:none">
                    <span><?= e($p['title']) ?></span>
                    <a href="<?= url('policies/show/' . $p['slug']) ?>" class="btn btn-outline" style="padding:4px 10px;font-size:12px">Xem trang riêng</a>
                </summary>
                <div style="margin-top:12px;color:#374151;white-space:pre-line;line-height:1.7">
                    <?= nl2br(e($p['description'] ?: 'Nội dung đang được cập nhật.')) ?>
                </div>
            </details>
        <?php endforeach; ?>
        <?php if (empty($policies)): ?>
            <p style="color:#6b7280">Chưa có chính sách nào.</p>
        <?php endif; ?>
    </div>
</div>
