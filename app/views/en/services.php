<div class="services-page">
    <h1 style="text-align: center; color: #1b5e20; margin-bottom: 3rem;">Our Services</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <?php foreach ($services as $service): ?>
        <div style="background: white; padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
            <div style="font-size: 4rem; margin-bottom: 1rem;"><?php echo $service['icon']; ?></div>
            <h3 style="color: #2e7d32; margin-bottom: 1rem;"><?php echo $service['title']; ?></h3>
            <p style="color: #666; line-height: 1.6;"><?php echo $service['description']; ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9); padding: 3rem; border-radius: 12px; margin-top: 4rem; text-align: center;">
        <h2 style="color: #1b5e20; margin-bottom: 1rem;">Looking for a special service?</h2>
        <p style="color: #555; margin-bottom: 2rem; font-size: 1.1rem;">We provide customized services to suit all your needs</p>
        <a href="<?php echo url('booking'); ?>" style="background: #4caf50; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 1.1rem;">
            Book Now
        </a>
    </div>
</div>

<style>
.services-page > div > div:hover {
    transform: translateY(-5px);
}
</style>