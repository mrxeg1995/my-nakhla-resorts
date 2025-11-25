<!-- Header -->
<header class="admin-header">
    <div class="welcome-section">
        <h1>📋 إدارة الحجوزات</h1>
        <p>عرض وإدارة جميع حجوزات العملاء في منتجعات النخلة</p>
    </div>
    <div class="user-menu">
        <div class="user-avatar">AD</div>
        <div style="text-align: left;">
            <div style="font-weight: 700; color: var(--primary);">المدير</div>
            <div style="font-size: 0.9rem; color: #666;">Admin</div>
        </div>
    </div>
</header>

<!-- Booking Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-content">
            <h3>إجمالي الحجوزات</h3>
            <div class="stat-number"><?php echo $stats['total']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-content">
            <h3>قيد الانتظار</h3>
            <div class="stat-number"><?php echo $stats['pending']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-content">
            <h3>مؤكدة</h3>
            <div class="stat-number"><?php echo $stats['confirmed']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">❌</div>
        <div class="stat-content">
            <h3>ملغية</h3>
            <div class="stat-number"><?php echo $stats['cancelled']; ?></div>
        </div>
    </div>
</div>

<!-- Bookings Table -->
<div class="content-section">
    <div class="section-header">
        <h2>📋 جميع الحجوزات</h2>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="exportBookings()">
                📥 تصدير البيانات
            </button>
            <a href="/my-nakhla-resorts/public/ar/booking" class="btn btn-primary">
                ➕ حجز جديد
            </a>
        </div>
    </div>

    <?php if (!empty($bookings)): ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>رقم الحجز</th>
                    <th>العميل</th>
                    <th>المنتجع</th>
                    <th>الوحدة</th>
                    <th>تاريخ الوصول</th>
                    <th>تاريخ المغادرة</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td>#<?php echo $booking['id']; ?></td>
                    <td>
                        <div>
                            <strong><?php echo $booking['customer_name'] ?? 'غير محدد'; ?></strong>
                            <?php if(isset($booking['customer_phone'])): ?>
                            <div style="font-size: 0.8rem; color: #666;"><?php echo $booking['customer_phone']; ?></div>
                            <?php endif; ?>
                            <?php if(isset($booking['customer_email'])): ?>
                            <div style="font-size: 0.8rem; color: #666;"><?php echo $booking['customer_email']; ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?php echo $booking['resort_name'] ?? 'غير محدد'; ?></td>
                    <td><?php echo $booking['unit_name'] ?? 'غير محدد'; ?></td>
                    <td>
                        <strong><?php echo date('Y-m-d', strtotime($booking['check_in'])); ?></strong>
                    </td>
                    <td>
                        <strong><?php echo date('Y-m-d', strtotime($booking['check_out'])); ?></strong>
                    </td>
                    <td>
                        <strong style="color: var(--primary);">
                            <?php echo number_format($booking['total_price'] ?? 0, 2); ?> ر.س
                        </strong>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $booking['status'] ?? 'pending'; ?>">
                            <?php 
                            $statusText = [
                                'pending' => '⏳ قيد الانتظار',
                                'confirmed' => '✅ مؤكد',
                                'cancelled' => '❌ ملغي'
                            ];
                            echo $statusText[$booking['status']] ?? '⏳ قيد الانتظار';
                            ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <?php if($booking['status'] == 'pending'): ?>
                                <button class="btn-icon btn-success" title="تأكيد الحجز" 
                                        onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'confirmed')">
                                    ✓
                                </button>
                                <button class="btn-icon btn-danger" title="إلغاء الحجز" 
                                        onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'cancelled')">
                                    ✕
                                </button>
                            <?php elseif($booking['status'] == 'confirmed'): ?>
                                <button class="btn-icon btn-danger" title="إلغاء الحجز" 
                                        onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'cancelled')">
                                    ✕
                                </button>
                            <?php elseif($booking['status'] == 'cancelled'): ?>
                                <button class="btn-icon btn-success" title="استعادة الحجز" 
                                        onclick="updateBookingStatus(<?php echo $booking['id']; ?>, 'pending')">
                                    🔄
                                </button>
                            <?php endif; ?>
                            <button class="btn-icon btn-info" title="عرض التفاصيل" 
                                    onclick="viewBookingDetails(<?php echo $booking['id']; ?>)">
                                👁️
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <div style="font-size: 4rem; margin-bottom: 1rem;">📋</div>
        <h3>لا توجد حجوزات</h3>
        <p>لم يتم العثور على أي حجوزات في النظام حتى الآن</p>
        <a href="/my-nakhla-resorts/public/ar/booking" class="btn btn-primary">
            ➕ إنشاء حجز جديد
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- JavaScript Functions -->
<script>
function updateBookingStatus(bookingId, status) {
    const statusText = {
        'pending': 'قيد الانتظار',
        'confirmed': 'مؤكد', 
        'cancelled': 'ملغي'
    };
    
    if(confirm(`هل أنت متأكد من تغيير حالة الحجز إلى "${statusText[status]}"؟`)) {
        fetch('/my-nakhla-resorts/public/admin/bookings/update-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                booking_id: bookingId,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال');
        });
    }
}

function viewBookingDetails(bookingId) {
    window.location.href = '/my-nakhla-resorts/public/admin/bookings/' + bookingId;
}

function exportBookings() {
    alert('📊 سيتم تصدير بيانات الحجوزات قريباً...');
}
</script>

<style>
.table-container {
    overflow-x: auto;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.btn-icon {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.btn-icon:hover {
    transform: translateY(-2px);
}

.btn-success { background: var(--success); color: white; }
.btn-danger { background: var(--danger); color: white; }
.btn-info { background: var(--info); color: white; }

.header-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.empty-state h3 {
    color: #333;
    margin-bottom: 0.5rem;
}

.status-pending {
    background: #ffc107;
    color: #000;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
}

.status-confirmed {
    background: var(--success);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
}

.status-cancelled {
    background: var(--danger);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
}
</style>