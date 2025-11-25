<div class="hero" style="text-align: center; padding: 4rem 0; background: linear-gradient(135deg, #e8f5e9, #c8e6c9); border-radius: 12px; margin-bottom: 3rem;">
    <h1 style="color: #2e7d32; font-size: 3rem; margin-bottom: 1rem;">مرحباً بكم في منتجعات النخلة</h1>
    <p style="font-size: 1.2rem; color: #555; margin-bottom: 2rem;">استمتع بتجربة فريدة من الراحة والرفاهية في أفضل المنتجعات</p>
    <a href="<?php echo url('resorts'); ?>" style="display: inline-block; background: #4caf50; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 1.1rem;">
        استعرض المنتجعات
    </a>
</div>

<div class="featured-resorts">
    <h2 style="text-align: center; color: #1b5e20; margin-bottom: 2rem;">منتجعاتنا المميزة</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <?php foreach ($featured_resorts as $resort): ?>
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div style="height: 200px; background: #e8f5e9; display: flex; align-items: center; justify-content: center; color: #2e7d32; font-size: 3rem;">
                🏝️
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="color: #1b5e20; margin-bottom: 0.5rem;"><?php echo $resort['name']; ?></h3>
                <p style="color: #666; margin-bottom: 1rem;"><?php echo $resort['location']; ?></p>
                <a href="<?php echo url('resorts/' . $resort['id']); ?>" style="color: #4caf50; text-decoration: none; font-weight: bold;">
                    عرض التفاصيل →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="features" style="margin-top: 4rem; padding: 3rem; background: #f5f5f5; border-radius: 12px;">
    <h2 style="text-align: center; color: #1b5e20; margin-bottom: 2rem;">لماذا تختار منتجعات النخلة؟</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; text-align: center;">
        <div>
            <div style="font-size: 3rem; margin-bottom: 1rem;">🏊</div>
            <h3 style="color: #2e7d32;">مسابح خاصة</h3>
            <p style="color: #666;">مسابح فاخرة بمقاسات مختلفة تناسب جميع الأذواق</p>
        </div>
        <div>
            <div style="font-size: 3rem; margin-bottom: 1rem;">🏠</div>
            <h3 style="color: #2e7d32;">وحدات فاخرة</h3>
            <p style="color: #666;">تصاميم راقية وتجهيزات متكاملة لراحتكم</p>
        </div>
        <div>
            <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
            <h3 style="color: #2e7d32;">أنشطة ترفيهية</h3>
            <p style="color: #666;">بلياردو، ألعاب، وجلسات خارجية مميزة</p>
        </div>
    </div>
</div>