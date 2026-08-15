<?php
// ============================================
// FOUREYSHOP - Front Controller (điểm vào)
// ============================================
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/App.php';

// Hàm tiện ích toàn cục
require_once __DIR__ . '/app/helpers/functions.php';

new App();
