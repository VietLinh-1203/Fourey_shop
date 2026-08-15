<?php
$cats = $categories ?? [];

// Nhóm danh mục thành cây 2 cấp để menu gọn gàng
// Mỗi nhóm có: label (tiêu đề), icon, children (mảng tên danh mục con trùng với TenDM trong DB)
$catGroups = [
    ['label' => 'PC Gaming',         'icon' => '🖥', 'children' => ['PC Gaming']],
    ['label' => 'Laptop',            'icon' => '💻', 'children' => ['Laptop']],
    ['label' => 'Linh kiện máy tính','icon' => '🧩', 'children' => ['CPU','Mainboard','VGA','RAM','Nguồn','Case']],
    ['label' => 'Lưu trữ',           'icon' => '💾', 'children' => ['SSD','HDD']],
    ['label' => 'Màn hình',          'icon' => '🖼', 'children' => ['Màn hình']],
    ['label' => 'Thiết bị ngoại vi', 'icon' => '⌨', 'children' => ['Bàn phím','Chuột','Tai nghe']],
    ['label' => 'Phụ kiện',          'icon' => '🎧', 'children' => ['Phụ kiện']],
];
// Tra cứu nhanh theo tên danh mục -> bản ghi (lấy slug/icon)
$catByName = [];
foreach ($cats as $c) { $catByName[mb_strtolower($c['name'])] = $c; }

// Navbar gọn: chỉ giữ link tiện ích, danh mục đã có ở mega menu phía trên
$navCats = [
    ['label' => '🏠 Trang chủ',  'href' => ''],
    ['label' => '🛒 Tất cả sản phẩm', 'href' => 'products'],
    ['label' => '🧰 PC Builder', 'href' => 'pcbuilder'],
];
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'FOUREYSHOP') ?></title>
    <meta name="description" content="FOUREYSHOP - Cửa hàng PC Gaming, laptop và linh kiện máy tính chính hãng.">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<header class="header">
    <div class="topbar">
        Miễn phí vận chuyển cho đơn hàng trên 500.000đ &nbsp;|&nbsp; Hotline: <strong>1800 1234</strong>
    </div>
    <div class="header-main container">
        <a href="<?= url('') ?>" class="logo">
            <span class="logo-mark">F</span>
            <span class="logo-text">FOUREY<span class="accent">SHOP</span></span>
        </a>

        <div class="cat-dropdown">
            <button class="cat-btn" id="catBtn">☰ Danh mục ▾</button>
            <div class="cat-menu" id="catMenu">
                <?php foreach ($catGroups as $g): ?>
                    <?php
                        // Lọc danh mục con thực sự có trong DB
                        $children = [];
                        foreach ($g['children'] as $name) {
                            $key = mb_strtolower($name);
                            if (isset($catByName[$key])) $children[] = $catByName[$key];
                        }
                        if (empty($children)) continue;
                        $first = $children[0];
                    ?>
                    <?php if (count($children) === 1): ?>
                        <a href="<?= url('products?category=' . $first['slug']) ?>" class="cat-item">
                            <span><?= e($g['icon']) ?> <?= e($g['label']) ?></span>
                        </a>
                    <?php else: ?>
                        <div class="cat-item has-sub">
                            <a href="<?= url('products?category=' . $first['slug']) ?>" class="cat-parent">
                                <span><?= e($g['icon']) ?> <?= e($g['label']) ?></span>
                                <span class="cat-caret">›</span>
                            </a>
                            <div class="cat-submenu">
                                <?php foreach ($children as $ch): ?>
                                    <a href="<?= url('products?category=' . $ch['slug']) ?>"><?= e($ch['name']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <form class="search" action="<?= url('products') ?>" method="get">
            <input type="text" name="q" placeholder="Tìm sản phẩm, thương hiệu..." value="<?= e($_GET['q'] ?? '') ?>">
            <button type="submit" aria-label="Tìm kiếm">🔍</button>
        </form>

        <div class="header-actions">
            <?php if ($user): ?>
                <a href="<?= url('account') ?>" class="action">👤 <span class="hide-sm"><?= e(explode(' ', $user['name'])[0]) ?></span></a>
            <?php else: ?>
                <a href="<?= url('auth/login') ?>" class="action">👤 <span class="hide-sm">Tài khoản</span></a>
            <?php endif; ?>
            <a href="<?= url('cart') ?>" class="action cart-link">🛒 <span class="hide-sm">Giỏ hàng</span>
                <span class="cart-badge" id="cartBadge" <?= cartCount() ? '' : 'style="display:none"' ?>><?= cartCount() ?></span>
            </a>
        </div>
    </div>
    <nav class="navbar">
        <div class="container nav-inner">
            <?php foreach ($navCats as $n): ?>
                <a href="<?= url($n['href']) ?>"><?= e($n['label']) ?></a>
            <?php endforeach; ?>
            <?php if (isAdmin()): ?><a href="<?= url('admin') ?>" class="admin-link">⚙ Quản trị</a>
            <?php elseif (isStaff()): ?><a href="<?= url('staff') ?>" class="admin-link">⚙ Nhân viên</a><?php endif; ?>
        </div>
    </nav>
</header>
<div id="toast" class="toast"></div>
<main>
