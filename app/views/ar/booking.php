<div class="booking-page">
    <h1 style="text-align: center; color: #1b5e20; margin-bottom: 2rem;">نموذج الحجز</h1>

    <?php if ($success): ?>
    <div style="background: #e8f5e9; color: #2e7d32; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
        <h3 style="margin-bottom: 0.5rem;">✅ تم إرسال طلب الحجز بنجاح!</h3>
        <p>سيتم التواصل معك قريباً لتأكيد الحجز. شكراً لاختيارك منتجعات النخلة</p>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <!-- نموذج الحجز -->
        <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2 style="color: #1b5e20; margin-bottom: 1.5rem; border-bottom: 2px solid #e8f5e9; padding-bottom: 0.5rem;">معلومات الحجز</h2>
            
            <form method="POST" action="<?php echo url('booking/send'); ?>">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">اختر المنتجع</label>
                    <select name="resort_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- اختر المنتجع --</option>
                        <?php foreach ($resorts as $resort): ?>
                        <option value="<?php echo $resort['id']; ?>"><?php echo $resort['name']; ?> - <?php echo $resort['location']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">نوع الوحدة</label>
                    <input type="text" name="unit_type" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;" placeholder="مثال: هوني داي، فيلا ملكية...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">تاريخ الوصول</label>
                        <input type="date" name="check_in" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">تاريخ المغادرة</label>
                        <input type="date" name="check_out" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">عدد الضيوف</label>
                    <select name="guests" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- اختر عدد الضيوف --</option>
                        <option value="1-2">1-2 أشخاص</option>
                        <option value="3-5">3-5 أشخاص</option>
                        <option value="6-10">6-10 أشخاص</option>
                        <option value="11-15">11-15 أشخاص</option>
                        <option value="16+">16+ أشخاص</option>
                    </select>
                </div>

                <h3 style="color: #1b5e20; margin: 2rem 0 1rem 0;">معلومات التواصل</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">الاسم الكامل</label>
                        <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">رقم الهاتف</label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">البريد الإلكتروني</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">ملاحظات إضافية</label>
                    <textarea name="message" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;" placeholder="أي متطلبات خاصة أو استفسارات..."></textarea>
                </div>

                <button type="submit" style="background: #4caf50; color: white; border: none; padding: 12px 30px; border-radius: 6px; font-size: 1.1rem; font-weight: bold; cursor: pointer; width: 100%;">
                    إرسال طلب الحجز
                </button>
            </form>
        </div>

        <!-- معلومات الحجز -->
        <div style="background: #f8f9fa; padding: 2rem; border-radius: 12px; height: fit-content;">
            <h2 style="color: #1b5e20; margin-bottom: 1.5rem;">معلومات مهمة</h2>
            
            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">🕒 أوقات الدخول والخروج</h3>
                <ul style="color: #666; line-height: 1.8;">
                    <li>الدخول: 2:00 ظهراً</li>
                    <li>الخروج: 4:00 صباحاً</li>
                    <li>المبيت حتى 10 صباحاً: +300 ر.س</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">💰 سياسة الحجز</h3>
                <ul style="color: #666; line-height: 1.8;">
                    <li>تأمين الحجز: 500 ر.س</li>
                    <li>يُعاد التأمين بعد التحقق من عدم وجود تلفيات</li>
                    <li>يمكن الإلغاء قبل 48 ساعة من موعد الحجز</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">📞 للاستفسار</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="https://wa.me/+966539777881" 
                       target="_blank"
                       style="background: #25D366; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        💬 واتساب للاستفسار
                    </a>
                    
                    <div style="text-align: center; color: #666; font-size: 0.9rem;">
                        متوسط وقت الرد: 15 دقيقة
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// تعيين الحد الأدنى للتاريخ ليكون اليوم
const today = new Date().toISOString().split('T')[0];
document.querySelector('input[name="check_in"]').min = today;
document.querySelector('input[name="check_out"]').min = today;

// عند تغيير تاريخ الوصول، تحديث الحد الأدنى لتاريخ المغادرة
document.querySelector('input[name="check_in"]').addEventListener('change', function() {
    document.querySelector('input[name="check_out"]').min = this.value;
});
</script>