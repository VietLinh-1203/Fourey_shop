<?php
// Hàm tiện ích dùng chung

// Định dạng giá VNĐ
function formatPrice($price): string
{
    return number_format((int)$price, 0, ',', '.') . 'đ';
}

// URL có BASE_URL
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// Asset trong public/
function asset(string $path): string
{
    return BASE_URL . '/public/' . ltrim($path, '/');
}

// Escape HTML
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Tổng số lượng trong giỏ
function cartCount(): int
{
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += (int)$item['quantity'];
        }
    }
    return $total;
}

// Tổng tiền giỏ hàng
function cartTotal(): int
{
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += (int)$item['price'] * (int)$item['quantity'];
        }
    }
    return $total;
}

// Người dùng đang đăng nhập?
function currentUser()
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin';
}

// Là nhân viên?
function isStaff(): bool
{
    return !empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'staff';
}

// Có quyền vào khu quản trị (admin hoặc nhân viên)?
function isStaffOrAdmin(): bool
{
    return isAdmin() || isStaff();
}

// Render sao đánh giá
function renderStars(float $rating): string
{
    $full = floor($rating);
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<span class="star ' . ($i <= $full ? 'on' : '') . '">★</span>';
    }
    return $html;
}

// Tên danh mục theo slug
function categoryLabel(string $slug, array $categories): string
{
    foreach ($categories as $c) {
        if ($c['slug'] === $slug) return $c['name'];
    }
    return $slug;
}
