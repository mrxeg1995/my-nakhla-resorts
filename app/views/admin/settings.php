<!-- Header -->
<header class="admin-header">
    <div class="welcome-section">
        <h1>⚙️ الإعدادات</h1>
        <p>إدارة إعدادات نظام منتجعات النخلة والتخصيصات</p>
    </div>
    <div class="user-menu">
        <div class="user-avatar">AD</div>
        <div style="text-align: left;">
            <div style="font-weight: 700; color: var(--primary);">المدير</div>
            <div style="font-size: 0.9rem; color: #666;">Admin</div>
        </div>
    </div>
</header>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Settings Forms -->
    <div class="content-section">
        <div class="section-header">
            <h2>⚙️ الإعدادات العامة</h2>
        </div>

        <form id="settingsForm">
            <!-- الموقع والعملة -->
            <div class="settings-group">
                <h3>🌍 إعدادات الموقع والعملة</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="site_name">اسم الموقع</label>
                        <input type="text" id="site_name" name="settings[site_name]" 
                               value="<?php echo $settings['site_name'] ?? 'منتجعات النخلة'; ?>" 
                               placeholder="اسم الموقع">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_currency">العملة</label>
                        <select id="site_currency" name="settings[site_currency]">
                            <option value="SAR" <?php echo ($settings['site_currency'] ?? 'SAR') === 'SAR' ? 'selected' : ''; ?>>ريال سعودي (ر.س)</option>
                            <option value="USD" <?php echo ($settings['site_currency'] ?? 'SAR') === 'USD' ? 'selected' : ''; ?>>دولار ($)</option>
                            <option value="EUR" <?php echo ($settings['site_currency'] ?? 'SAR') === 'EUR' ? 'selected' : ''; ?>>يورو (€)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- الحجوزات -->
            <div class="settings-group">
                <h3>📋 إعدادات الحجوزات</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="max_booking_days">الحد الأقصى لأيام الحجز</label>
                        <input type="number" id="max_booking_days" name="settings[max_booking_days]" 
                               value="<?php echo $settings['max_booking_days'] ?? '30'; ?>" 
                               min="1" max="365">
                    </div>
                    
                    <div class="form-group">
                        <label for="cancellation_hours">ساعات الإلغاء المسموحة</label>
                        <input type="number" id="cancellation_hours" name="settings[cancellation_hours]" 
                               value="<?php echo $settings['cancellation_hours'] ?? '24'; ?>" 
                               min="1" max="168">
                    </div>
                </div>
            </div>

            <!-- الإشعارات -->
            <div class="settings-group">
                <h3>🔔 إعدادات الإشعارات</h3>
                <div class="form-grid">
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="email_notifications" name="settings[email_notifications]" 
                               value="1" <?php echo ($settings['email_notifications'] ?? '1') ? 'checked' : ''; ?>>
                        <label for="email_notifications">تفعيل الإشعارات البريدية</label>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <input type="checkbox" id="sms_notifications" name="settings[sms_notifications]" 
                               value="1" <?php echo ($settings['sms_notifications'] ?? '0') ? 'checked' : ''; ?>>
                        <label for="sms_notifications">تفعيل الإشعارات النصية</label>
                    </div>
                </div>
            </div>

            <!-- المظهر -->
            <div class="settings-group">
                <h3>🎨 إعدادات المظهر</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="theme_color">لون السمة الرئيسي</label>
                        <input type="color" id="theme_color" name="settings[theme_color]" 
                               value="<?php echo $settings['theme_color'] ?? '#3498db'; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="language">اللغة الافتراضية</label>
                        <select id="language" name="settings[language]">
                            <option value="ar" <?php echo ($settings['language'] ?? 'ar') === 'ar' ? 'selected' : ''; ?>>العربية</option>
                            <option value="en" <?php echo ($settings['language'] ?? 'ar') === 'en' ? 'selected' : ''; ?>>English</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- الأمان -->
            <div class="settings-group">
                <h3>🔒 إعدادات الأمان</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="session_timeout">مهلة الجلسة (دقائق)</label>
                        <input type="number" id="session_timeout" name="settings[session_timeout]" 
                               value="<?php echo $settings['session_timeout'] ?? '60'; ?>" 
                               min="5" max="1440">
                    </div>
                    
                    <div class="form-group">
                        <label for="max_login_attempts">الحد الأقصى لمحاولات الدخول</label>
                        <input type="number" id="max_login_attempts" name="settings[max_login_attempts]" 
                               value="<?php echo $settings['max_login_attempts'] ?? '5'; ?>" 
                               min="1" max="10">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    💾 حفظ الإعدادات
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetSettings()">
                    🔄 إعادة تعيين
                </button>
            </div>
        </form>
    </div>

    <!-- System Information -->
    <div class="content-section">
        <div class="section-header">
            <h2>🖥️ معلومات النظام</h2>
        </div>

        <div class="system-info">
            <div class="info-item">
                <strong>إصدار PHP:</strong>
                <span><?php echo $systemInfo['php_version']; ?></span>
            </div>
            
            <div class="info-item">
                <strong>الخادم:</strong>
                <span><?php echo $systemInfo['server_software']; ?></span>
            </div>
            
            <div class="info-item">
                <strong>قاعدة البيانات:</strong>
                <span><?php echo $systemInfo['database_version']; ?></span>
            </div>
            
            <div class="info-item">
                <strong>الحد الأقصى للرفع:</strong>
                <span><?php echo $systemInfo['upload_max_filesize']; ?></span>
            </div>
            
            <div class="info-item">
                <strong>وقت التنفيذ الأقصى:</strong>
                <span><?php echo $systemInfo['max_execution_time']; ?> ثانية</span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div style="margin-top: 2rem;">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">🚀 إجراءات سريعة</h3>
            <div class="quick-actions">
                <button class="action-card" onclick="clearCache()">
                    <div class="action-icon">🧹</div>
                    <div>مسح الذاكرة المؤقتة</div>
                </button>
                
                <button class="action-card" onclick="backupDatabase()">
                    <div class="action-icon">💾</div>
                    <div>نسخ احتياطي</div>
                </button>
                
                <button class="action-card" onclick="checkUpdates()">
                    <div class="action-icon">🔄</div>
                    <div>فحص التحديثات</div>
                </button>
                
                <button class="action-card" onclick="systemLogs()">
                    <div class="action-icon">📋</div>
                    <div>سجلات النظام</div>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/my-nakhla-resorts/public/admin/settings/update', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showNotification('تم حفظ الإعدادات بنجاح', 'success');
        } else {
            showNotification('حدث خطأ أثناء حفظ الإعدادات', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('حدث خطأ في الاتصال', 'error');
    });
});

function resetSettings() {
    if(confirm('هل أنت متأكد من إعادة تعيين جميع الإعدادات إلى القيم الافتراضية؟')) {
        document.getElementById('settingsForm').reset();
        showNotification('تم إعادة تعيين الإعدادات', 'info');
    }
}

function clearCache() {
    // كود مسح الذاكرة المؤقتة
    showNotification('تم مسح الذاكرة المؤقتة', 'success');
}

function backupDatabase() {
    // كود النسخ الاحتياطي
    showNotification('جاري إنشاء نسخة احتياطية...', 'info');
}

function checkUpdates() {
    // كود فحص التحديثات
    showNotification('جاري فحص التحديثات...', 'info');
}

function systemLogs() {
    // كود عرض سجلات النظام
    window.location.href = '/my-nakhla-resorts/public/admin/logs';
}

function showNotification(message, type) {
    // دالة لعرض الإشعارات
    alert(message); // يمكن استبدالها بنظام إشعارات متقدم
}
</script>

<style>
.settings-group {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    border: 1px solid #e9ecef;
}

.settings-group h3 {
    color: var(--primary);
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #333;
}

.form-group input, .form-group select {
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
}

.checkbox-group {
    flex-direction: row;
    align-items: center;
    gap: 0.5rem;
}

.checkbox-group input {
    width: auto;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}

.system-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
}

.info-item strong {
    color: #333;
}

.quick-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.action-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border-color: var(--primary);
}
</style>