<?php
// Thanh điều hướng khu quản trị. Đặt $adminActive (và $base) trước khi include.
$active = $adminActive ?? '';
$base   = $base ?? 'admin';
$tabs = [
    'index'      => ['label' => 'Tổng quan',  'href' => ''],
    'products'   => ['label' => 'Sản phẩm',   'href' => '/products'],
    'categories' => ['label' => 'Danh mục',   'href' => '/categories'],
    'orders'     => ['label' => 'Đơn hàng',   'href' => '/orders'],
    'customers'  => ['label' => 'Khách hàng', 'href' => '/customers'],
    'policies'   => ['label' => 'Chính sách', 'href' => '/policies'],
    'stats'      => ['label' => 'Thống kê',   'href' => '/stats'],
];
// Nhân viên không có mục quản lý khách hàng
if ($base === 'staff') unset($tabs['customers']);
?>
<div class="admin-tabs">
    <?php foreach ($tabs as $key => $t): ?>
        <a href="<?= url($base . $t['href']) ?>"<?= $key === $active ? ' class="active"' : '' ?>><?= e($t['label']) ?></a>
    <?php endforeach; ?>
</div>
