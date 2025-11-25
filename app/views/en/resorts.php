<div class="resorts-page">
    <h1 style="text-align: center; color: #1b5e20; margin-bottom: 2rem;">Our Resorts</h1>
    
    <!-- City Filter -->
    <div class="filters" style="background: white; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 1rem; color: #2e7d32;">Filter by City:</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <button class="city-filter active" data-city="all" style="background: #4caf50; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;">All</button>
            <?php foreach ($cities as $city): ?>
            <button class="city-filter" data-city="<?php echo $city; ?>" style="background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; padding: 8px 16px; border-radius: 6px; cursor: pointer;"><?php echo $city; ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Resorts List -->
    <div class="resorts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
        <?php foreach ($resorts as $resort): ?>
        <div class="resort-card" data-city="<?php echo $resort['location']; ?>" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div style="height: 250px; background: #e8f5e9; display: flex; align-items: center; justify-content: center; color: #2e7d32; font-size: 4rem; position: relative;">
                🏝️
                <span style="position: absolute; top: 1rem; left: 1rem; background: #ff9800; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem;">
                    <?php echo $resort['location']; ?>
                </span>
            </div>
            
            <div style="padding: 1.5rem;">
                <h3 style="color: #1b5e20; margin-bottom: 0.5rem; font-size: 1.3rem;"><?php echo $resort['name_en']; ?></h3>
                <p style="color: #666; margin-bottom: 1rem; line-height: 1.5;"><?php echo $resort['description']; ?></p>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
                    <a href="<?php echo url('resorts/' . $resort['id']); ?>" style="background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background 0.3s ease;">
                        View Details
                    </a>
                    
                    <a href="https://wa.me/<?php echo $resort['whatsapp']; ?>?text=Hello, I want to inquire about <?php echo urlencode($resort['name_en']); ?>" 
                       target="_blank" 
                       style="background: #25D366; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>💬</span> WhatsApp
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('.city-filter');
    const resortCards = document.querySelectorAll('.resort-card');
    
    filters.forEach(filter => {
        filter.addEventListener('click', function() {
            // Remove active from all buttons
            filters.forEach(f => f.classList.remove('active'));
            // Add active to selected button
            this.classList.add('active');
            
            const city = this.dataset.city;
            
            // Filter resorts
            resortCards.forEach(card => {
                if (city === 'all' || card.dataset.city === city) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>