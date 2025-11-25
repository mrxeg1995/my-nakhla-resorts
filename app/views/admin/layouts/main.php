<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'لوحة التحكم'; ?> - منتجعات النخلة</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>

<body class="admin-body">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h1>🏝️ النخلة</h1>
        </div>
        
        <nav class="sidebar-nav">
            <a href="/my-nakhla-resorts/public/admin/dashboard" class="nav-item active">
                <span class="nav-icon">📊</span>
                <span>لوحة التحكم</span>
            </a>
            <a href="/my-nakhla-resorts/public/admin/resorts" class="nav-item">
                <span class="nav-icon">🏝️</span>
                <span>إدارة المنتجعات</span>
            </a>
            <a href="/my-nakhla-resorts/public/admin/units" class="nav-item">
                <span class="nav-icon">🏠</span>
                <span>إدارة الوحدات</span>
            </a>
            <a href="/my-nakhla-resorts/public/admin/bookings" class="nav-item">
                <span class="nav-icon">📋</span>
                <span>إدارة الحجوزات</span>
            </a>
            <a href="/my-nakhla-resorts/public/admin/settings" class="nav-item">
                <span class="nav-icon">⚙️</span>
                <span>الإعدادات</span>
            </a>
            <a href="/my-nakhla-resorts/public/" class="nav-item">
                <span class="nav-icon">🌐</span>
                <span>الموقع الرئيسي</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <?php echo $content; ?>
    </main>

    <script src="<?php echo asset('js/admin.js'); ?>"></script>
</body>
</html>