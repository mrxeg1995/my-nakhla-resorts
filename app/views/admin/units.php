<!-- Header -->
<header class="admin-header">
    <div class="welcome-section">
        <h1>🏠 إدارة الوحدات</h1>
        <p>عرض وإدارة جميع وحدات الإقامة في منتجعات النخلة</p>
    </div>
    <div class="user-menu">
        <div class="user-avatar">AD</div>
        <div style="text-align: left;">
            <div style="font-weight: 700; color: var(--primary);">المدير</div>
            <div style="font-size: 0.9rem; color: #666;">Admin</div>
        </div>
    </div>
</header>

<!-- Units Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-content">
            <h3>إجمالي الوحدات</h3>
            <div class="stat-number"><?php echo $stats['totalUnits']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-content">
            <h3>وحدات متاحة</h3>
            <div class="stat-number"><?php echo $stats['availableUnits']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-content">
            <h3>وحدات مشغولة</h3>
            <div class="stat-number"><?php echo $stats['occupiedUnits']; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🏝️</div>
        <div class="stat-content">
            <h3>منتجعات نشطة</h3>
            <div class="stat-number"><?php echo $stats['totalResorts']; ?></div>
        </div>
    </div>
</div>

<!-- Units Table -->
<div class="content-section">
    <div class="section-header">
        <h2>🏠 جميع الوحدات</h2>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="exportUnits()">
                📥 تصدير البيانات
            </button>
            <button class="btn btn-primary" onclick="showAddUnitModal()">
                ➕ إضافة وحدة جديدة
            </button>
        </div>
    </div>

    <?php if (!empty($units)): ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>اسم الوحدة</th>
                    <th>المنتجع</th>
                    <th>السعة</th>
                    <th>الغرف</th>
                    <th>المسبح</th>
                    <th>المساحة</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($units as $unit): ?>
                <tr>
                    <td>
                        <strong><?php echo $unit['name']; ?></strong>
                    </td>
                    <td>
                        <div>
                            <strong><?php echo $unit['resort_name']; ?></strong>
                            <div style="font-size: 0.8rem; color: #666;"><?php echo $unit['resort_location']; ?></div>
                        </div>
                    </td>
                    <td>
                        <span class="capacity-badge">
                            <?php echo $unit['capacity']; ?> أشخاص
                        </span>
                    </td>
                    <td>
                        <div style="max-width: 150px; font-size: 0.9rem;">
                            <?php echo mb_substr($unit['rooms'] ?? 'غير محدد', 0, 30) . '...'; ?>
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem;">
                            <?php echo $unit['pool_size'] ?? 'غير محدد'; ?>
                        </div>
                    </td>
                    <td>
                        <span class="area-badge">
                            <?php echo $unit['area'] ?? 'غير محدد'; ?>
                        </span>
                    </td>
                    <td>
                        <div>
                            <strong style="color: var(--primary);">
                                <?php echo number_format($unit['weekday_price'] ?? 0, 2); ?> ر.س
                            </strong>
                            <div style="font-size: 0.8rem; color: #666;">
                                نهاية: <?php echo number_format($unit['weekend_price'] ?? 0, 2); ?> ر.س
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $unit['is_available'] ? 'active' : 'inactive'; ?>">
                            <?php echo $unit['is_available'] ? '✅ متاحة' : '⏳ مشغولة'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon btn-info" title="عرض التفاصيل" 
                                    onclick="viewUnit(<?php echo $unit['id']; ?>)">
                                👁️
                            </button>
                            <button class="btn-icon btn-warning" title="تعديل الوحدة" 
                                    onclick="editUnit(<?php echo $unit['id']; ?>)">
                                ✏️
                            </button>
                            <button class="btn-icon btn-danger" title="حذف الوحدة" 
                                    onclick="deleteUnit(<?php echo $unit['id']; ?>)">
                                🗑️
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
        <div style="font-size: 4rem; margin-bottom: 1rem;">🏠</div>
        <h3>لا توجد وحدات</h3>
        <p>لم يتم العثور على أي وحدات في النظام حتى الآن</p>
        <button class="btn btn-primary" onclick="showAddUnitModal()">
            ➕ إضافة وحدة جديدة
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Add Unit Modal -->
<div id="addUnitModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>➕ إضافة وحدة جديدة</h3>
            <span class="close" onclick="closeAddUnitModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addUnitForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">اسم الوحدة *</label>
                        <input type="text" id="name" name="name" required placeholder="مثال: هوني داي 1">
                    </div>
                    
                    <div class="form-group">
                        <label for="resort_id">المنتجع *</label>
                        <select id="resort_id" name="resort_id" required>
                            <option value="">اختر المنتجع</option>
                            <?php foreach ($resorts as $resort): ?>
                            <option value="<?php echo $resort['id']; ?>">
                                <?php echo $resort['name_ar']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="capacity">السعة (عدد الأشخاص) *</label>
                        <input type="number" id="capacity" name="capacity" required min="1" max="50" placeholder="مثال: 7">
                    </div>
                    
                    <div class="form-group">
                        <label for="area">المساحة (م²)</label>
                        <input type="text" id="area" name="area" placeholder="مثال: 420 م²">
                    </div>
                </div>

                <div class="form-group">
                    <label for="rooms">الغرف والتجهيزات</label>
                    <textarea id="rooms" name="rooms" rows="2" placeholder="مثال: مجلس، مطبخ أمريكي، غرفة نوم ماستر"></textarea>
                </div>

                <div class="form-group">
                    <label for="pool_size">مواصفات المسبح</label>
                    <input type="text" id="pool_size" name="pool_size" placeholder="مثال: 7×5 م | عمق 60–200 سم">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="weekday_price">سعر أيام الأسبوع (ر.س) *</label>
                        <input type="number" id="weekday_price" name="weekday_price" required min="0" placeholder="مثال: 800">
                    </div>
                    
                    <div class="form-group">
                        <label for="weekend_price">سعر نهاية الأسبوع (ر.س)</label>
                        <input type="number" id="weekend_price" name="weekend_price" min="0" placeholder="اتركه فارغاً إذا نفس السعر">
                    </div>
                </div>

                <div class="form-group">
                    <label>المميزات الإضافية</label>
                    <div class="features-grid">
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="wifi">
                            <span>📶 وايفاي مجاني</span>
                        </label>
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="tv">
                            <span>📺 تلفزيون بشاشة مسطحة</span>
                        </label>
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="ac">
                            <span>❄️ تكييف مركزي</span>
                        </label>
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="kitchen">
                            <span>👨‍🍳 مطبخ مجهز</span>
                        </label>
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="balcony">
                            <span>🌅 بلكونة/تراس</span>
                        </label>
                        <label class="feature-checkbox">
                            <input type="checkbox" name="features[]" value="parking">
                            <span>🅿️ موقف سيارات</span>
                        </label>
                    </div>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="is_available" name="is_available" value="1" checked>
                    <label for="is_available">الوحدة متاحة للحجز</label>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeAddUnitModal()">إلغاء</button>
            <button type="button" class="btn btn-primary" onclick="submitUnitForm()">💾 حفظ الوحدة</button>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
function showAddUnitModal() {
    document.getElementById('addUnitModal').style.display = 'block';
}

function closeAddUnitModal() {
    document.getElementById('addUnitModal').style.display = 'none';
    document.getElementById('addUnitForm').reset();
}

function submitUnitForm() {
    const form = document.getElementById('addUnitForm');
    const formData = new FormData(form);
    
    // تحقق من الحقول المطلوبة
    const name = document.getElementById('name').value;
    const resortId = document.getElementById('resort_id').value;
    const capacity = document.getElementById('capacity').value;
    const weekdayPrice = document.getElementById('weekday_price').value;
    
    if (!name || !resortId || !capacity || !weekdayPrice) {
        alert('⚠️ الرجاء ملء جميع الحقول المطلوبة');
        return;
    }
    
    fetch('/my-nakhla-resorts/public/admin/units/create', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('✅ ' + data.message);
            closeAddUnitModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            alert('❌ ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ حدث خطأ في الاتصال بالخادم');
    });
}

function deleteUnit(unitId) {
    if(confirm('⚠️ هل أنت متأكد من حذف هذه الوحدة؟')) {
        fetch('/my-nakhla-resorts/public/admin/units/delete/' + unitId, {
            method: 'DELETE'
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

function viewUnit(unitId) {
    window.location.href = '/my-nakhla-resorts/public/admin/units/' + unitId;
}

function editUnit(unitId) {
    window.location.href = '/my-nakhla-resorts/public/admin/units/edit/' + unitId;
}

function exportUnits() {
    alert('📊 سيتم تصدير بيانات الوحدات قريباً...');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addUnitModal');
    if (event.target === modal) {
        closeAddUnitModal();
    }
}
</script>

<style>
.capacity-badge {
    background: #e3f2fd;
    color: #1976d2;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.area-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.features-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.feature-checkbox {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
    font-size: 0.9rem;
}

.feature-checkbox:hover {
    background: #e9ecef;
}

.feature-checkbox input {
    margin: 0;
}
</style>