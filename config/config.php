<?php
// ======================================================
// CẤU HÌNH ỨNG DỤNG - FOUREYSHOP (PHP MVC + MySQL)
// ======================================================

// --- Kết nối CSDL (XAMPP mặc định) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'fourey_db');
define('DB_USER', 'root');
define('DB_PASS', '');        // XAMPP mặc định không có mật khẩu
define('DB_CHARSET', 'utf8mb4');

// --- Đường dẫn gốc (BASE URL) ---
// Đổi 'foureyshop' thành tên thư mục bạn đặt trong htdocs nếu khác.
define('BASE_URL', '/foureyshop');

// --- Controller & action mặc định ---
define('DEFAULT_CONTROLLER', 'Home');
define('DEFAULT_ACTION', 'index');

// Múi giờ
date_default_timezone_set('Asia/Ho_Chi_Minh');
