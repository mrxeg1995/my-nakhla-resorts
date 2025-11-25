<?php
// app/core/bootstrap.php
session_start();

// تعريف مسارات المشروع
define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// رفع ملفات الإعدادات
require_once APP_PATH . '/core/autoload.php';
require_once APP_PATH . '/core/config.php';
require_once APP_PATH . '/core/db.php'; // ← تأكد من وجود هذا السطر
require_once APP_PATH . '/core/helpers.php';

// تهيئة الاتصال بقاعدة البيانات
try {
    $db = Database::getInstance();
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}