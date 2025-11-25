<!-- Header -->
<header class="admin-header">
    <div class="welcome-section">
        <h1>🏝️ إدارة المنتجعات</h1>
        <p>عرض وإدارة جميع منتجعات النخلة وإضافة منتجعات جديدة</p>
    </div>
    <div class="user-menu">
        <div class="user-avatar">AD</div>
        <div style="text-align: left;">
            <div style="font-weight: 700; color: var(--primary);">المدير</div>
            <div style="font-size: 0.9rem; color: #666;">Admin</div>
        </div>
    </div>
</header>

<!-- Resorts Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏝️</div>
        <div class="stat-content">
            <h3>إجمالي المنتجعات</h3>
            <div class="stat-number"><?php echo $stats['totalResorts']; ?></div>
            <div class="stat-change change-up">
                <span>+<?php echo $stats['activeResorts']; ?> نشطة</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-content">
            <h3>إجمالي الوحدات</h3>
            <div class="stat-number"><?php echo $stats['totalUnits']; ?></div>
            <div class="stat-change change-up">
                <span>+<?php echo $stats['availableUnits']; ?> متاحة</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-content">
            <h3>معدل الإشغال</h3>
            <div class="stat-number">82%</div>
            <div class="stat-change change-up">
                <span>+7% عن الشهر الماضي</span>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-content">
            <h3>التقييم العام</h3>
            <div class="stat-number">4.8/5</div>
            <div class="stat-change change-up">
                <span>+0.2 عن الأسبوع الماضي</span>
            </div>
        </div>
    </div>
</div>

<!-- Resorts Table -->
<div class="content-section">
    <div class="section-header">
        <h2>🏝️ جميع المنتجعات</h2>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="exportResorts()">
                📥 تصدير البيانات
            </button>
            <button class="btn btn-primary" onclick="showAddResortModal()">
                ➕ إضافة منتجع جديد
            </button>
        </div>
    </div>

    <?php if (!empty($resorts)): ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>اسم المنتجع</th>
                    <th>الموقع</th>
                    <th>الوحدات</th>
                    <th>المميزات</th>
                    <th>الحالة</th>
                    <th>تاريخ الإضافة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resorts as $resort): ?>
                <tr>
                    <td>
                        <div class="resort-image">
                            <?php if(isset($resort['main_image']) && $resort['main_image']): ?>
                                <img src="/my-nakhla-resorts/public/uploads/<?php echo $resort['main_image']; ?>" alt="<?php echo $resort['name_ar']; ?>">
                            <?php else: ?>
                                <div class="image-placeholder">🏝️</div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div>
                            <strong><?php echo $resort['name_ar']; ?></strong>
                            <div style="font-size: 0.8rem; color: #666;"><?php echo $resort['name_en']; ?></div>
                        </div>
                    </td>
                    <td><?php echo $resort['location'] ?? 'غير محدد'; ?></td>
                    <td>
                        <div>
                            <strong><?php echo $resort['units_count'] ?? 0; ?> وحدة</strong>
                            <div style="font-size: 0.8rem; color: var(--success);">
                                <?php echo $resort['available_units'] ?? 0; ?> متاحة
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="amenities-preview">
                            <?php
                            $amenities = json_decode($resort['amenities'] ?? '[]', true);
                            $amenityIcons = [
                                'pool' => '🏊',
                                'wifi' => '📶',
                                'parking' => '🅿️',
                                'restaurant' => '🍴',
                                'gym' => '💪',
                                'spa' => '💆'
                            ];
                            
                            $displayAmenities = array_slice($amenities, 0, 3);
                            foreach ($displayAmenities as $amenity) {
                                echo '<span class="amenity-tag">' . ($amenityIcons[$amenity] ?? '⭐') . '</span>';
                            }
                            if (count($amenities) > 3) {
                                echo '<span class="amenity-more">+' . (count($amenities) - 3) . '</span>';
                            }
                            ?>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $resort['is_active'] ? 'active' : 'inactive'; ?>">
                            <?php echo $resort['is_active'] ? '✅ نشط' : '❌ غير نشط'; ?>
                        </span>
                    </td>
                    <td><?php echo date('Y-m-d', strtotime($resort['created_at'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon btn-info" title="عرض التفاصيل" 
                                    onclick="viewResort(<?php echo $resort['id']; ?>)">
                                👁️
                            </button>
                            <button class="btn-icon btn-warning" title="تعديل المنتجع" 
                                    onclick="editResort(<?php echo $resort['id']; ?>)">
                                ✏️
                            </button>
                            <button class="btn-icon btn-danger" title="حذف المنتجع" 
                                    onclick="deleteResort(<?php echo $resort['id']; ?>)">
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
        <div style="font-size: 4rem; margin-bottom: 1rem;">🏝️</div>
        <h3>لا توجد منتجعات</h3>
        <p>لم يتم العثور على أي منتجعات في النظام حتى الآن</p>
        <button class="btn btn-primary" onclick="showAddResortModal()">
            ➕ إضافة منتجع جديد
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Add Resort Modal -->
<div id="addResortModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>➕ إضافة منتجع جديد</h3>
            <span class="close" onclick="closeAddResortModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addResortForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name_ar">اسم المنتجع (عربي) *</label>
                        <input type="text" id="name_ar" name="name_ar" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="name_en">اسم المنتجع (إنجليزي) *</label>
                        <input type="text" id="name_en" name="name_en" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description_ar">الوصف (عربي)</label>
                    <textarea id="description_ar" name="description_ar" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="description_en">الوصف (إنجليزي)</label>
                    <textarea id="description_en" name="description_en" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="location">الموقع *</label>
                    <input type="text" id="location" name="location" required>
                </div>

                <div class="form-group">
                    <label>المميزات</label>
                    <div class="amenities-grid">
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="pool">
                            <span>🏊 مسبح</span>
                        </label>
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="wifi">
                            <span>📶 وايفاي</span>
                        </label>
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="parking">
                            <span>🅿️ موقف سيارات</span>
                        </label>
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="restaurant">
                            <span>🍴 مطعم</span>
                        </label>
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="gym">
                            <span>💪 نادي رياضي</span>
                        </label>
                        <label class="amenity-checkbox">
                            <input type="checkbox" name="amenities[]" value="spa">
                            <span>💆 سبا</span>
                        </label>
                    </div>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                    <label for="is_active">تفعيل المنتجع فور الإضافة</label>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeAddResortModal()">إلغاء</button>
            <button type="button" class="btn btn-primary" onclick="submitResortForm()">💾 حفظ المنتجع</button>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
function showAddResortModal() {
    document.getElementById('addResortModal').style.display = 'block';
}

function closeAddResortModal() {
    document.getElementById('addResortModal').style.display = 'none';
}

function submitResortForm() {
    const form = document.getElementById('addResortForm');
    const formData = new FormData(form);
    
    fetch('/my-nakhla-resorts/public/admin/resorts/create', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification('تم إضافة المنتجع بنجاح', 'success');
            closeAddResortModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('حدث خطأ أثناء إضافة المنتجع', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('حدث خطأ في الاتصال', 'error');
    });
}

function deleteResort(resortId) {
    if(confirm('هل أنت متأكد من حذف هذا المنتجع؟ سيتم حذف جميع الوحدات المرتبطة به أيضاً.')) {
        fetch('/my-nakhla-resorts/public/admin/resorts/delete/' + resortId, {
            method: 'DELETE'
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showNotification('تم حذف المنتجع بنجاح', 'success');
                location.reload();
            } else {
                showNotification('حدث خطأ أثناء حذف المنتجع', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('حدث خطأ في الاتصال', 'error');
        });
    }
}

function viewResort(resortId) {
    window.location.href = '/my-nakhla-resorts/public/admin/resorts/' + resortId;
}

function editResort(resortId) {
    window.location.href = '/my-nakhla-resorts/public/admin/resorts/edit/' + resortId;
}

function exportResorts() {
    alert('سيتم تصدير بيانات المنتجعات قريباً...');
}

function showNotification(message, type) {
    // دالة لعرض الإشعارات
    alert(message);
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addResortModal');
    if (event.target === modal) {
        closeAddResortModal();
    }
}
</script>

<style>
.resort-image {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    overflow: hidden;
}

.resort-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    width: 100%;
    height: 100%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.amenities-preview {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.amenity-tag {
    background: #e3f2fd;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.8rem;
}

.amenity-more {
    background: #f5f5f5;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.8rem;
    color: #666;
}

.amenities-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.amenity-checkbox {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.amenity-checkbox:hover {
    background: #e9ecef;
}

.amenity-checkbox input {
    margin: 0;
}

.status-active {
    background: var(--success);
    color: white;
}

.status-inactive {
    background: var(--danger);
    color: white;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 0;
    border-radius: 10px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: var(--primary);
}

.close {
    font-size: 2rem;
    cursor: pointer;
    color: #999;
}

.close:hover {
    color: #333;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    box-sizing: border-box;
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.checkbox-group input {
    width: auto;
}
</style>