<?php /** @var array $p */ ?>
<div class="product-card">
    <a href="<?= url('products/show/' . $p['slug']) ?>" class="product-thumb">
        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
        <div class="badges">
            <?php if (!empty($p['is_new'])): ?><span class="badge new">MỚI</span><?php endif; ?>
            <?php if (!empty($p['is_bestseller'])): ?><span class="badge best">HOT</span><?php endif; ?>
            <?php if (!empty($p['is_sale']) && !empty($p['original_price'])): ?>
                <span class="badge sale">-<?= round((1 - $p['price'] / $p['original_price']) * 100) ?>%</span>
            <?php endif; ?>
        </div>
    </a>
    <div class="product-body">
        <span class="product-cat"><?= e($p['brand']) ?></span>
        <a href="<?= url('products/show/' . $p['slug']) ?>" class="product-name"><?= e($p['name']) ?></a>
        <div><span class="stars"><?= renderStars((float)$p['rating']) ?></span> <span class="reviews">(<?= (int)$p['reviews'] ?>)</span></div>
        <div class="price-row">
            <span class="price"><?= formatPrice($p['price']) ?></span>
            <?php if (!empty($p['original_price'])): ?><span class="price-old"><?= formatPrice($p['original_price']) ?></span><?php endif; ?>
        </div>
        <div class="product-actions">
            <button class="btn btn-primary btn-block" data-add-to-cart="<?= (int)$p['id'] ?>">🛒 Thêm vào giỏ</button>
        </div>
    </div>
</div>
