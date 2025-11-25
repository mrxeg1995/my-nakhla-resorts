<!-- Header -->
<header class="admin-header">
    <div class="welcome-section">
        <h1>مرحباً بك في لوحة التحكم! 👋</h1>
        <p>إدارة متكاملة لمنتجعات النخلة - كل ما تحتاجه في مكان واحد</p>
        <div id="live-clock" style="margin-top: 1rem;"></div>
    </div>
    <div class="user-menu">
        <div class="user-avatar">AD</div>
        <div style="text-align: left;">
            <div style="font-weight: 700; color: var(--primary);">المدير</div>
            <div style="font-size: 0.9rem; color: #666;">Admin</div>
        </div>
    </div>
</header>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-content">
            <h3>إجمالي الحجوزات</h3>
            <div class="stat-number"><?php echo $stats['totalBookings']; ?></div>
            <div class="stat-change change-up">
                <span>+12% عن الشهر الماضي</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-content">
            <h3>إجمالي الإيرادات</h3>
            <div class="stat-number"><?php echo $stats['revenue']; ?> ر.س</div>
            <div class="stat-change change-up">
                <span>+8% عن الشهر الماضي</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🏝️</div>
        <div class="stat-content">
            <h3>المنتجعات النشطة</h3>
            <div class="stat-number"><?php echo $stats['resortsCount']; ?></div>
            <div class="stat-change change-up">
                <span>+2 منتجع جديد</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-content">
            <h3>معدل الإشغال</h3>
            <div class="stat-number">78%</div>
            <div class="stat-change change-up">
                <span>+5% عن الأسبوع الماضي</span>
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Recent Bookings -->
    <div class="content-section">
        <div class="section-header">
            <h2>📋 آخر الحجوزات</h2>
            <a href="/my-nakhla-resorts/public/admin/bookings" class="btn btn-primary">
                عرض الكل
            </a>
        </div>
        
        <?php if (!empty($recentBookings)): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>العميل</th>
                    <th>المنتجع</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>المبلغ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $booking): ?>
                <tr>
                    <td><?php echo $booking['customer_name'] ?? 'غير محدد'; ?></td>
                    <td><?php echo $booking['resort_name'] ?? 'غير محدد'; ?></td>
                    <td><?php echo date('Y-m-d', strtotime($booking['created_at'])); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $booking['status'] ?? 'pending'; ?>">
                            <?php 
                            $statusText = [
                                'pending' => 'قيد الانتظار',
                                'confirmed' => 'مؤكد',
                                'cancelled' => 'ملغي'
                            ];
                            echo $statusText[$booking['status']] ?? 'قيد الانتظار';
                            ?>
                        </span>
                    </td>
                    <td><?php echo number_format($booking['total_price'] ?? 0, 2); ?> ر.س</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: #666; padding: 2rem;">لا توجد حجوزات حديثة</p>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="content-section">
        <div class="section-header">
            <h2>🚀 إجراءات سريعة</h2>
        </div>
        
        <div class="quick-actions">
            <a href="/my-nakhla-resorts/public/admin/resorts" class="action-card">
                <div class="action-icon">🏝️</div>
                <div>إضافة منتجع</div>
            </a>
            
            <a href="/my-nakhla-resorts/public/admin/units" class="action-card">
                <div class="action-icon">🏠</div>
                <div>إدارة الوحدات</div>
            </a>
            
            <a href="/my-nakhla-resorts/public/admin/bookings" class="action-card">
                <div class="action-icon">📋</div>
                <div>عرض الحجوزات</div>
            </a>
            
            <a href="/my-nakhla-resorts/public/ar/booking" class="action-card">
                <div class="action-icon">➕</div>
                <div>حجز جديد</div>
            </a>
        </div>

        <!-- System Status -->
        <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(52, 152, 219, 0.1); border-radius: 10px;">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">🟢 حالة النظام</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <strong>قاعدة البيانات:</strong>
                    <span style="color: var(--success);">🟢 نشطة</span>
                </div>
                <div>
                    <strong>الخادم:</strong>
                    <span style="color: var(--success);">🟢 يعمل</span>
                </div>
                <div>
                    <strong>التحديثات:</strong>
                    <span style="color: var(--success);">🟢 محدث</span>
                </div>
                <div>
                    <strong>الأمان:</strong>
                    <span style="color: var(--success);">🟢 محمي</span>
                </div>
            </div>
        </div>
    </div>
</div>