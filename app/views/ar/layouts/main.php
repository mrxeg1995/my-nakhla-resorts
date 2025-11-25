<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'منتجعات النخلة'; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>

<body>
    <!-- الهيدر -->
    <header style="background: #2e7d32; color: white; padding: 1rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="margin: 0;">
                    <a href="<?php echo url('home'); ?>" style="color: white; text-decoration: none;">
                        منتجعات النخلة
                    </a>
                </h1>

                <nav>
                    <ul style="list-style: none; display: flex; gap: 2rem; margin: 0;">
                        <!-- في الهيدر -->
                        <li><a href="<?php echo url(''); ?>" style="color: white; text-decoration: none;">الرئيسية</a>
                        </li>
                        <li><a href="<?php echo url('resorts'); ?>"
                                style="color: white; text-decoration: none;">المنتجعات</a></li>

                        <li><a href="<?php echo url('services'); ?>"
                                style="color: white; text-decoration: none;">الخدمات</a></li>
                        <li><a href="<?php echo url('about'); ?>" style="color: white; text-decoration: none;">من
                                نحن</a></li>
                        <li><a href="<?php echo url('booking'); ?>"
                                style="color: white; text-decoration: none;">الحجز</a></li>
                    </ul>
                </nav>

                <div>
                    <a href="<?php echo str_replace('/ar/', '/en/', url('')); ?>"
                        style="color: white; text-decoration: none;">English</a>
                </div>
            </div>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main style="min-height: 80vh; padding: 2rem 0;">
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <!-- الفوتر -->
    <footer style="background: #333; color: white; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
                <div>
                    <h3>منتجعات النخلة</h3>
                    <p>أفضل تجربة إقامة واستجمام في المملكة</p>
                </div>
                <div>
                    <h3>روابط سريعة</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="<?php echo url('privacy'); ?>" style="color: #ccc; text-decoration: none;">سياسة
                                الخصوصية</a></li>
                        <li><a href="<?php echo url('about'); ?>" style="color: #ccc; text-decoration: none;">من نحن</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3>اتصل بنا</h3>
                    <p>واتساب: +966539777881</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #555;">
                <p>&copy; 2024 منتجعات النخلة. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo asset('js/main.js'); ?>"></script>
</body>

</html>