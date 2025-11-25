<div class="booking-page">
    <h1 style="text-align: center; color: #1b5e20; margin-bottom: 2rem;">Booking Form</h1>

    <?php if ($success): ?>
    <div style="background: #e8f5e9; color: #2e7d32; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
        <h3 style="margin-bottom: 0.5rem;">✅ Booking request sent successfully!</h3>
        <p>We will contact you soon to confirm your booking. Thank you for choosing Nakhla Resorts</p>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <!-- Booking Form -->
        <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h2 style="color: #1b5e20; margin-bottom: 1.5rem; border-bottom: 2px solid #e8f5e9; padding-bottom: 0.5rem;">Booking Information</h2>
            
            <form method="POST" action="<?php echo url('booking/send'); ?>">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Select Resort</label>
                    <select name="resort_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- Select Resort --</option>
                        <?php foreach ($resorts as $resort): ?>
                        <option value="<?php echo $resort['id']; ?>"><?php echo $resort['name_en']; ?> - <?php echo $resort['location']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Unit Type</label>
                    <input type="text" name="unit_type" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;" placeholder="e.g., Honey Day, Royal Villa...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Check-in Date</label>
                        <input type="date" name="check_in" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Check-out Date</label>
                        <input type="date" name="check_out" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Number of Guests</label>
                    <select name="guests" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- Select Number of Guests --</option>
                        <option value="1-2">1-2 People</option>
                        <option value="3-5">3-5 People</option>
                        <option value="6-10">6-10 People</option>
                        <option value="11-15">11-15 People</option>
                        <option value="16+">16+ People</option>
                    </select>
                </div>

                <h3 style="color: #1b5e20; margin: 2rem 0 1rem 0;">Contact Information</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Full Name</label>
                        <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Phone Number</label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Email Address</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Additional Notes</label>
                    <textarea name="message" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem;" placeholder="Any special requirements or inquiries..."></textarea>
                </div>

                <button type="submit" style="background: #4caf50; color: white; border: none; padding: 12px 30px; border-radius: 6px; font-size: 1.1rem; font-weight: bold; cursor: pointer; width: 100%;">
                    Submit Booking Request
                </button>
            </form>
        </div>

        <!-- Booking Information -->
        <div style="background: #f8f9fa; padding: 2rem; border-radius: 12px; height: fit-content;">
            <h2 style="color: #1b5e20; margin-bottom: 1.5rem;">Important Information</h2>
            
            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">🕒 Check-in/Check-out Times</h3>
                <ul style="color: #666; line-height: 1.8;">
                    <li>Check-in: 2:00 PM</li>
                    <li>Check-out: 4:00 AM</li>
                    <li>Overnight until 10 AM: +300 SAR</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">💰 Booking Policy</h3>
                <ul style="color: #666; line-height: 1.8;">
                    <li>Booking deposit: 500 SAR</li>
                    <li>Deposit refunded after damage check</li>
                    <li>Cancellation available 48 hours before booking</li>
                </ul>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3 style="color: #2e7d32; margin-bottom: 1rem;">📞 For Inquiries</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="https://wa.me/+966539777881" 
                       target="_blank"
                       style="background: #25D366; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        💬 WhatsApp for Inquiries
                    </a>
                    
                    <div style="text-align: center; color: #666; font-size: 0.9rem;">
                        Average response time: 15 minutes
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Set minimum date to today
const today = new Date().toISOString().split('T')[0];
document.querySelector('input[name="check_in"]').min = today;
document.querySelector('input[name="check_out"]').min = today;

// Update check-out min date when check-in changes
document.querySelector('input[name="check_in"]').addEventListener('change', function() {
    document.querySelector('input[name="check_out"]').min = this.value;
});
</script>