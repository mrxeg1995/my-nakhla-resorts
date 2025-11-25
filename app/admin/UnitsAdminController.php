<?php
class UnitsAdminController {
    public function index() {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>إدارة الوحدات - لوحة التحكم</title>
            <style>
                body { font-family: Arial; margin: 0; padding: 0; background: #f5f5f5; }
                .admin-header { background: #2c3e50; color: white; padding: 1rem 0; }
                .admin-nav { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
                .admin-nav ul { list-style: none; display: flex; gap: 2rem; margin: 0; padding: 0; }
                .admin-nav a { color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 4px; }
                .admin-nav a:hover { background: rgba(255,255,255,0.1); }
                .admin-main { max-width: 1200px; margin: 2rem auto; padding: 0 20px; }
                .content-box { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            </style>
        </head>
        <body>
            <header class='admin-header'>
                <div class='admin-nav'>
                    <h1>🏠 إدارة الوحدات</h1>
                    <nav>
                        <ul>
                            <li><a href='/my-nakhla-resorts/public/admin/dashboard'>📊 الرئيسية</a></li>
                            <li><a href='/my-nakhla-resorts/public/admin/resorts'>🏝️ المنتجعات</a></li>
                            <li><a href='/my-nakhla-resorts/public/admin/units'>🏠 الوحدات</a></li>
                            <li><a href='/my-nakhla-resorts/public/admin/bookings'>📋 الحجوزات</a></li>
                            <li><a href='/my-nakhla-resorts/public/'>🌐 الموقع الرئيسي</a></li>
                        </ul>
                    </nav>
                </div>
            </header>

            <main class='admin-main'>
                <div class='content-box'>
                    <h2>🏠 إدارة الوحدات السكنية</h2>
                    <p>هنا يمكنك إضافة وتعديل وحذف الوحدات السكنية للمنتجعات.</p>
                    <p>✅ هذه الصفحة جاهزة - سنضيف النماذج والجداول لاحقاً</p>
                    
                    <div style='margin-top: 2rem;'>
                        <button style='background: #2ecc71; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;'>
                            🏠 إضافة وحدة جديدة
                        </button>
                    </div>
                </div>
            </main>
        </body>
        </html>
        ";
    }
}