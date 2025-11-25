<div class="resort-details">
    <!-- Page Header -->
    <div style="background: white; padding: 2rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: between; align-items: start; gap: 2rem;">
            <div style="flex: 1;">
                <h1 style="color: #1b5e20; margin-bottom: 0.5rem;"><?php echo $resort['name_en']; ?></h1>
                <p style="color: #666; font-size: 1.1rem; margin-bottom: 1rem;"><?php echo $resort['description']; ?></p>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <span style="background: #e8f5e9; color: #2e7d32; padding: 6px 12px; border-radius: 20px; font-size: 0.9rem;">
                        📍 <?php echo $resort['location']; ?>
                    </span>
                    <span style="background: #fff3e0; color: #e65100; padding: 6px 12px; border-radius: 20px; font-size: 0.9rem;">
                        🏊 Private Pools
                    </span>
                </div>
            </div>
            
            <div style="width: 300px; height: 200px; background: #e8f5e9; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: #2e7d32;">
                🏝️
            </div>
        </div>
    </div>

    <!-- Available Units -->
    <div class="units-section" style="background: white; padding: 2rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h2 style="color: #1b5e20; margin-bottom: 1.5rem; border-bottom: 2px solid #e8f5e9; padding-bottom: 0.5rem;">Available Units</h2>
        
        <?php if (!empty($units)): ?>
        <div class="units-grid" style="display: grid; gap: 1.5rem;">
            <?php foreach ($units as $unit): ?>
            <div class="unit-card" style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 1.5rem; background: #fafafa;">
                <div style="display: flex; justify-content: between; align-items: start; gap: 1rem;">
                    <div style="flex: 1;">
                        <h3 style="color: #2e7d32; margin-bottom: 0.5rem;"><?php echo $unit['name']; ?></h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <strong>👥 Capacity:</strong> <?php echo $unit['capacity']; ?>
                            </div>
                            <div>
                                <strong>🚪 Rooms:</strong> <?php echo $unit['rooms']; ?>
                            </div>
                            <div>
                                <strong>🏊 Pool:</strong> <?php echo $unit['pool']; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="background: #4caf50; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo $this->getUnitPrice($unit['name']); ?>
                        </div>
                        <button onclick="openBookingModal('<?php echo $unit['name']; ?>')" 
                                style="background: #ff9800; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold;">
                            Book Now
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p style="text-align: center; color: #666; padding: 2rem;">No units available at the moment</p>
        <?php endif; ?>
    </div>

    <!-- Contact Information -->
    <div class="contact-section" style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h2 style="color: #1b5e20; margin-bottom: 1rem;">For Booking & Inquiries</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="https://wa.me/<?php echo $whatsapp_number; ?>" 
               target="_blank"
               style="background: #25D366; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: flex; align-items: center; gap: 0.5rem;">
                💬 Contact via WhatsApp
            </a>
            
            <a href="<?php echo url('booking'); ?>?resort=<?php echo $resort['id']; ?>" 
               style="background: #4caf50; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">
                📋 Booking Form
            </a>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div id="bookingModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 2rem; border-radius: 12px; width: 90%; max-width: 500px;">
        <h3 style="color: #1b5e20; margin-bottom: 1rem;">Book Unit</h3>
        <form id="quickBookingForm" method="POST" action="<?php echo url('booking/whatsapp'); ?>">
            <input type="hidden" name="resort_name" value="<?php echo $resort['name_en']; ?>">
            <input type="hidden" name="whatsapp_number" value="<?php echo $whatsapp_number; ?>">
            <input type="hidden" name="unit_type" id="modalUnitType">
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Phone</label>
                <input type="tel" name="phone" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" style="background: #25D366; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; flex: 1;">
                    Send via WhatsApp
                </button>
                <button type="button" onclick="closeBookingModal()" style="background: #666; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; flex: 1;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openBookingModal(unitType) {
    document.getElementById('modalUnitType').value = unitType;
    document.getElementById('bookingModal').style.display = 'flex';
}

function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('bookingModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBookingModal();
    }
});
</script>

<style>
.unit-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
</style>