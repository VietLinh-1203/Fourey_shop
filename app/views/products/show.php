<div class="container">
    <div class="breadcrumb">
        <a href="<?= url('') ?>">Trang chủ</a> /
        <a href="<?= url('products?category=' . $product['category']) ?>"><?= e(categoryLabel($product['category'], $categories)) ?></a> /
        <?= e($product['name']) ?>
    </div>

    <div class="detail">
        <div class="detail-gallery">
            <img src="<?= e($product['images'][0]) ?>" alt="<?= e($product['name']) ?>" class="main" id="mainImg">
            <?php if (count($product['images']) > 1): ?>
                <div class="thumbs">
                    <?php foreach ($product['images'] as $i => $img): ?>
                        <img src="<?= e($img) ?>" data-thumb class="<?= $i === 0 ? 'active' : '' ?>" alt="thumb">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div>
            <h1><?= e($product['name']) ?></h1>
            <div class="meta">
                <span class="stars"><?= renderStars((float)$product['rating']) ?></span>
                <span><?= (int)$product['reviews'] ?> đánh giá</span>
                <span>Thương hiệu: <strong><?= e($product['brand']) ?></strong></span>
            </div>
            <div class="price-box">
                <span class="price"><?= formatPrice($product['price']) ?></span>
                <?php if (!empty($product['original_price'])): ?>
                    <span class="price-old"><?= formatPrice($product['original_price']) ?></span>
                <?php endif; ?>
                <div style="margin-top:8px">
                    <?php if ((int)$product['stock'] > 0): ?>
                        <span class="stock-in">✔ Còn hàng (<?= (int)$product['stock'] ?> sản phẩm)</span>
                    <?php else: ?>
                        <span class="stock-out">✖ Hết hàng</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="product-description" style="color:#374151;font-size:15px;line-height:1.75;margin-bottom:18px;text-align:justify">
                <?php
                    $desc = trim((string)($product['description'] ?? ''));
                    if ($desc !== ''):
                        // Nếu DB đã có sẵn xuống dòng thì giữ nguyên các đoạn đó,
                        // ngược lại tự tách câu theo dấu . ! ? trước chữ in hoa.
                        if (preg_match('/\R/u', $desc)) {
                            $paragraphs = preg_split('/\R+/u', $desc);
                        } else {
                            $paragraphs = preg_split('/(?<=[.!?])\s+(?=[A-ZĐÂÊÔƠƯÁÀẢÃẠÉÈẺẼẸÍÌỈĨỊÓÒỎÕỌÚÙỦŨỤÝỲỶỸỴ])/u', $desc);
                        }
                        foreach ($paragraphs as $para):
                            $para = trim($para);
                            if ($para === '') continue;
                ?>
                    <p style="margin:0 0 12px"><?= nl2br(e($para)) ?></p>
                <?php endforeach; endif; ?>
            </div>

            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                <div class="qty">
                    <button data-qty="minus" type="button">−</button>
                    <input type="text" id="qtyInput" value="1" readonly>
                    <button data-qty="plus" type="button">+</button>
                </div>
                <button class="btn btn-primary btn-lg" data-add-to-cart="<?= (int)$product['id'] ?>">🛒 Thêm vào giỏ</button>
                <button class="btn btn-dark btn-lg" type="button" data-buy-now="<?= (int)$product['id'] ?>">Mua ngay</button>
            </div>
        </div>
    </div>

    <div class="detail-tabs">
        <h3>Thông số kỹ thuật</h3>
        <table class="spec-table">
            <?php foreach ($product['specs'] as $k => $v): ?>
                <tr><td><?= e($k) ?></td><td><?= e($v) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if (!empty($related)): ?>
        <section class="section">
            <div class="section-head"><div><h2>Sản phẩm liên quan</h2></div></div>
            <div class="product-grid">
                <?php foreach ($related as $p) { include __DIR__ . '/../partials/product_card.php'; } ?>
            </div>
        </section>
    <?php endif; ?>
</div>
