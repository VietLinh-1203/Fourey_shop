<div class="container">
    <!-- Hero -->
    <section class="hero">
        <div>
            <span class="hero-badge">🔥 Khuyến mãi tháng này</span>
            <h1>Xây dựng <span class="accent">PC Gaming</span><br>trong mơ của bạn</h1>
            <p>Linh kiện chính hãng, giá tốt nhất thị trường. Tư vấn build PC miễn phí, bảo hành uy tín.</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap">
                <a href="<?= url('products') ?>" class="btn btn-primary btn-lg">Mua sắm ngay</a>
                <a href="<?= url('pcbuilder') ?>" class="btn btn-outline btn-lg" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.3)">⚡ Build PC</a>
            </div>
            <div class="hero-stats">
                <div><b>30+</b><span>Sản phẩm</span></div>
                <div><b>15</b><span>Danh mục</span></div>
                <div><b>24/7</b><span>Hỗ trợ</span></div>
            </div>
        </div>
        <div style="font-size:120px;line-height:1">🖥️</div>
    </section>

    <!-- Promo -->
    <section class="promo">
        <div><span class="ico">🚚</span><div><b>Miễn phí vận chuyển</b><small>Đơn từ 500.000đ</small></div></div>
        <div><span class="ico">🛡️</span><div><b>Bảo hành chính hãng</b><small>Lên đến 36 tháng</small></div></div>
        <div><span class="ico">💳</span><div><b>Trả góp 0%</b><small>Qua thẻ tín dụng</small></div></div>
        <div><span class="ico">↩️</span><div><b>Đổi trả 7 ngày</b><small>Nếu lỗi nhà sản xuất</small></div></div>
    </section>

    <!-- Categories -->
    <section class="section">
        <div class="section-head"><div><h2>Danh mục sản phẩm</h2></div></div>
        <div class="cat-grid">
            <?php foreach (array_slice($categories, 0, 16) as $c): ?>
                <a href="<?= url('products?category=' . $c['slug']) ?>" class="cat-card">
                    <div class="icon"><?= e($c['icon']) ?></div>
                    <span><?= e($c['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php
    $sections = [
        ['Sản phẩm nổi bật', 'Được nhiều khách hàng yêu thích', $featured, 'products'],
        ['Sản phẩm mới', 'Vừa cập nhật về kho', $newProducts, 'products?filter=new'],
        ['Bán chạy nhất', 'Top sản phẩm tháng này', $bestSellers, 'products?filter=bestseller'],
        ['Khuyến mãi hot', 'Ưu đãi có thời hạn', $saleProducts, 'products?filter=sale'],
    ];
    foreach ($sections as $s):
        if (empty($s[2])) continue; ?>
        <section class="section">
            <div class="section-head">
                <div><h2><?= e($s[0]) ?></h2><p><?= e($s[1]) ?></p></div>
                <a href="<?= url($s[3]) ?>" class="view-all">Xem tất cả →</a>
            </div>
            <div class="product-grid">
                <?php foreach ($s[2] as $p) { include __DIR__ . '/../partials/product_card.php'; } ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
