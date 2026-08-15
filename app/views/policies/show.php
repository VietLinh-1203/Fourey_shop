<div class="container" style="padding:24px 0 48px">
    <div class="page-head">
        <a href="<?= url('policies') ?>" style="color:#6b7280;font-size:13px">&larr; Quay lại danh sách chính sách</a>
        <h1 style="margin-top:6px"><?= e($policy['title']) ?></h1>
    </div>

    <div style="display:grid;grid-template-columns:240px 1fr;gap:24px;margin-top:12px">
        <aside style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px;height:fit-content">
            <h4 style="margin:0 0 10px;font-size:14px;color:#6b7280;text-transform:uppercase">Chính sách khác</h4>
            <?php foreach ($policies as $p): ?>
                <a href="<?= url('policies/show/' . $p['slug']) ?>"
                   style="display:block;padding:8px 6px;border-radius:6px;text-decoration:none;color:<?= $p['slug']===$policy['slug']?'#dc2626':'#111827' ?>;font-weight:<?= $p['slug']===$policy['slug']?'600':'400' ?>;background:<?= $p['slug']===$policy['slug']?'#fef2f2':'transparent' ?>">
                    <?= e($p['title']) ?>
                </a>
            <?php endforeach; ?>
        </aside>
        <article style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:22px;line-height:1.8;color:#1f2937">
            <div style="white-space:pre-line"><?= nl2br(e($policy['description'] ?: 'Nội dung đang được cập nhật.')) ?></div>
            <?php if (!empty($policy['updated_at'])): ?>
                <p style="margin-top:24px;color:#9ca3af;font-size:12px">Cập nhật lần cuối: <?= e($policy['updated_at']) ?></p>
            <?php endif; ?>
        </article>
    </div>
</div>
<style>
@media (max-width: 768px){
    .container > div[style*="grid-template-columns:240px"]{grid-template-columns:1fr !important;}
}
</style>
