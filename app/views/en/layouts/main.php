<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Nakhla Resorts'; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>

<body>
    <!-- Header -->
    <header style="background: #2e7d32; color: white; padding: 1rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="margin: 0;">
                    <a href="<?php echo url('home'); ?>" style="color: white; text-decoration: none;">
                        Nakhla Resorts
                    </a>
                </h1>

                <nav>
                    <ul style="list-style: none; display: flex; gap: 2rem; margin: 0;">
                        <li><a href="<?php echo url(''); ?>" style="color: white; text-decoration: none;">Home</a></li>
                        <li><a href="<?php echo url('resorts'); ?>"
                                style="color: white; text-decoration: none;">Resorts</a></li>
                        <li><a href="<?php echo url('services'); ?>"
                                style="color: white; text-decoration: none;">Services</a></li>
                        <li><a href="<?php echo url('about'); ?>" style="color: white; text-decoration: none;">About</a>
                        </li>
                        <li><a href="<?php echo url('booking'); ?>"
                                style="color: white; text-decoration: none;">Booking</a></li>
                    </ul>
                </nav>

                <div>
                    <a href="<?php echo str_replace('/en/', '/ar/', url('')); ?>"
                        style="color: white; text-decoration: none;">العربية</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main style="min-height: 80vh; padding: 2rem 0;">
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background: #333; color: white; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;">
                <div>
                    <h3>Nakhla Resorts</h3>
                    <p>Best accommodation and recreation experience in the Kingdom</p>
                </div>
                <div>
                    <h3>Quick Links</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="<?php echo url('privacy'); ?>" style="color: #ccc; text-decoration: none;">Privacy
                                Policy</a></li>
                        <li><a href="<?php echo url('about'); ?>" style="color: #ccc; text-decoration: none;">About
                                Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Contact Us</h3>
                    <p>WhatsApp: +966539777881</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #555;">
                <p>&copy; 2024 Nakhla Resorts. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo asset('js/main.js'); ?>"></script>
</body>

</html>