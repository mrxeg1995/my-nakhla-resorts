// ملف JavaScript الرئيسي للواجهة الأمامية

document.addEventListener('DOMContentLoaded', function() {
    // تحسين تجربة المستخدم
    initSmoothScrolling();
    initFormValidation();
    initImageLoading();
    initWhatsAppButtons();
});

// التمرير السلس للروابط
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// التحقق من النماذج
function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    highlightField(field);
                } else {
                    removeHighlight(field);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showMessage('يرجى ملء جميع الحقول المطلوبة', 'error');
            }
        });
    });
}

// إظهار رسائل للمستخدم
function showMessage(message, type = 'info') {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.innerHTML = `
        <div style="position: fixed; top: 20px; right: 20px; background: ${type === 'error' ? '#f44336' : '#4caf50'}; 
                   color: white; padding: 1rem; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
                   z-index: 1000; max-width: 300px;">
            ${message}
        </div>
    `;
    
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// تلوين الحقول المطلوبة
function highlightField(field) {
    field.style.borderColor = '#f44336';
    field.style.backgroundColor = '#ffebee';
}

function removeHighlight(field) {
    field.style.borderColor = '';
    field.style.backgroundColor = '';
}

// تحسين تحميل الصور
function initImageLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// تحسين أزرار الواتساب
function initWhatsAppButtons() {
    const whatsappButtons = document.querySelectorAll('a[href*="wa.me"]');
    
    whatsappButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // تتبع النقرات (يمكن إضافة Google Analytics هنا)
            console.log('WhatsApp button clicked:', this.href);
        });
    });
}

// دالة مساعدة للتواريخ
function formatDate(date) {
    return new Date(date).toLocaleDateString('ar-SA');
}

// دالة لحساب السعر الإجمالي
function calculateTotalPrice(unitPrice, nights, guests) {
    const basePrice = parseInt(unitPrice) || 0;
    const nightsCount = parseInt(nights) || 1;
    const guestsCount = parseInt(guests) || 1;
    
    return basePrice * nightsCount * Math.max(1, Math.ceil(guestsCount / 4));
}

// إظهار/إخفاء المحتوى
function toggleContent(selector) {
    const element = document.querySelector(selector);
    if (element) {
        element.style.display = element.style.display === 'none' ? 'block' : 'none';
    }
}

// نسخ النص للحافظة
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showMessage('تم نسخ النص', 'success');
    }).catch(() => {
        showMessage('فشل نسخ النص', 'error');
    });
}