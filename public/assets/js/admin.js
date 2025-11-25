// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // تحريك الإحصائيات عند التمرير
    initScrollAnimations();
    
    // تفعيل تأثيرات البطاقات
    initCardEffects();
    
    // تحديث الوقت الحي
    initLiveClock();
    
    // تحميل البيانات الحية
    loadLiveData();
});

function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // تطبيق الأنيميشن على البطاقات
    document.querySelectorAll('.stat-card, .content-section').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
}

function initCardEffects() {
    // تأثير التموج على الأزرار
    document.querySelectorAll('.btn, .action-card').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple 0.6s linear;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
}

function initLiveClock() {
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('ar-SA', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('ar-SA', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        const clockElement = document.getElementById('live-clock');
        if (clockElement) {
            clockElement.innerHTML = `
                <div style="text-align: center;">
                    <div style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem;">${dateString}</div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: var(--primary);">${timeString}</div>
                </div>
            `;
        }
    }
    
    updateClock();
    setInterval(updateClock, 1000);
}

function loadLiveData() {
    // محاكاة بيانات حية
    setInterval(() => {
        // تحديث أرقام الإحصائيات بشكل حي
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const current = parseInt(stat.textContent.replace(/[^\d]/g, ''));
            const change = Math.floor(Math.random() * 10) - 2; // تغيير عشوائي
            const newValue = Math.max(0, current + change);
            stat.textContent = stat.textContent.replace(/\d+/, newValue.toLocaleString());
        });
    }, 5000);
}

// إضافة أنيميشن الريبل في الـ CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);