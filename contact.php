<?php include 'header.php'; ?>

<h2>Contact Us</h2>
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
    <div style="background: #fff; padding: 30px; border-radius: 8px;">
        <h3>Send us a message</h3>
        <form onsubmit="alert('Message sent! We will reply to your email.'); return false;" style="margin-top: 15px;">
            <input type="text" placeholder="Name" required style="width: 100%; padding: 10px; margin-bottom: 10px;">
            <input type="email" placeholder="Email" required style="width: 100%; padding: 10px; margin-bottom: 10px;">
            <textarea placeholder="Message" required style="width: 100%; padding: 10px; margin-bottom: 10px; height: 100px;"></textarea>
            <button type="submit" class="btn">Send Email</button>
        </form>
    </div>
    
    <div style="background: #fff; padding: 30px; border-radius: 8px;">
        <h3>Follow Us</h3>
        <p style="margin: 10px 0;"><strong>Instagram:</strong> @dripdistrict.ph</p>
        <p style="margin: 10px 0;"><strong>TikTok:</strong> @dripdistrict.ph</p>
        
        <h3 style="margin-top: 30px;">FAQ / Policy</h3>
        <details style="margin-top: 10px; cursor: pointer;">
            <summary><strong>Shipping Policy</strong></summary>
            <p style="font-size: 14px; margin-top: 5px;">Orders are processed within 24 hours. Delivery takes 3-5 business days.</p>
        </details>
        <details style="margin-top: 10px; cursor: pointer;">
            <summary><strong>Returns & Exchanges</strong></summary>
            <p style="font-size: 14px; margin-top: 5px;">We only accept returns for defective items. No size exchanges for limited drops.</p>
        </details>
    </div>
</div>

<?php include 'footer.php'; ?>