<div class="container">
    <div class="breadcrumb"><a href="<?= url('') ?>">Trang chủ</a> / Sản phẩm
        <?php if ($opts['q']): ?> / Tìm kiếm: "<?= e($opts['q']) ?>"<?php endif; ?>
    </div>

    <div class="shop-layout">
        <aside class="sidebar">
            <div class="group">
                <h3>Danh mục</h3>
                <a href="<?= url('products') ?>" class="<?= $opts['category'] === '' ? 'active' : '' ?>">Tất cả</a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= url('products?category=' . $c['slug']) ?>" class="<?= $opts['category'] === $c['slug'] ? 'active' : '' ?>">
                        <?= e($c['icon']) ?> <?= e($c['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="group">
                <h3>Thương hiệu</h3>
                <a href="<?= url('products') ?>" class="<?= $opts['brand'] === '' ? 'active' : '' ?>">Tất cả</a>
                <?php foreach ($brands as $b): ?>
                    <a href="<?= url('products?brand=' . urlencode($b) . ($opts['category'] ? '&category=' . $opts['category'] : '')) ?>" class="<?= $opts['brand'] === $b ? 'active' : '' ?>"><?= e($b) ?></a>
                <?php endforeach; ?>
            </div>
        </aside>

        <div>
            <div class="shop-toolbar">
                <div>
                    <h1 style="font-size:22px"><?= $opts['category'] ? e(categoryLabel($opts['category'], $categories)) : 'Tất cả sản phẩm' ?></h1>
                    <p style="color:#6b7280;font-size:14px"><?= count($products) ?> sản phẩm</p>
                </div>
                <form method="get" id="sortForm">
                    <?php foreach (['category','brand','q','filter'] as $k): if ($opts[$k]): ?>
                        <input type="hidden" name="<?= $k ?>" value="<?= e($opts[$k]) ?>">
                    <?php endif; endforeach; ?>
                    <select name="sort" onchange="document.getElementById('sortForm').submit()">
                        <option value="">Sắp xếp: Mặc định</option>
                        <option value="price-asc" <?= $opts['sort']==='price-asc'?'selected':'' ?>>Giá thấp → cao</option>
                        <option value="price-desc" <?= $opts['sort']==='price-desc'?'selected':'' ?>>Giá cao → thấp</option>
                        <option value="rating" <?= $opts['sort']==='rating'?'selected':'' ?>>Đánh giá cao</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty"><div class="ico">🔍</div><p>Không tìm thấy sản phẩm phù hợp.</p></div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $p) { include __DIR__ . '/../partials/product_card.php'; } ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
