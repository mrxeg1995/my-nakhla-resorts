<?php
// تعريف المسارات
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', __DIR__);

// Debug الـ URI
echo "<!-- DEBUG INFO -->";
echo "<!-- REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? '') . " -->";
echo "<!-- QUERY_STRING: " . ($_SERVER['QUERY_STRING'] ?? '') . " -->";

// رفع الملفات الأساسية
require_once APP_PATH . '/core/db.php';
require_once APP_PATH . '/core/functions.php';
require_once APP_PATH . '/core/router.php';

// تشغيل التطبيق
$router = new Router();
$router->run();