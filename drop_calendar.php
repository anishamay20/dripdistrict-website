<?php 
include 'firebase.php'; 
include 'header.php'; 
$drops = fb_get('drops');
?>

<div class="hero" style="background: #111;">
    <h1 style="color: var(--primary);">UPCOMING DROPS</h1>
    <p>Set your alarms. Our limited edition pieces sell out fast.</p>
</div>

<div style="display: grid; gap: 20px;">
    <?php if ($drops): foreach ($drops as $drop): ?>
        <div style="background: #fff; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h2><?php echo htmlspecialchars($drop['title']); ?></h2>
            <p style="color: #666; margin-bottom: 20px;">Date: <?php echo date('F j, Y, g:i a', strtotime($drop['date'])); ?></p>
            
            <div id="countdown-<?php echo md5($drop['title']); ?>" style="font-size: 2em; font-weight: bold; color: #e74c3c;"></div>
            
            <script>
                var countDownDate_<?php echo md5($drop['title']); ?> = <?php echo strtotime($drop['date']) * 1000; ?>;
                var x_<?php echo md5($drop['title']); ?> = setInterval(function() {
                    var now = new Date().getTime();
                    var distance = countDownDate_<?php echo md5($drop['title']); ?> - now;
                    
                    var d = Math.floor(distance / (1000 * 60 * 60 * 24));
                    var h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    var s = Math.floor((distance % (1000 * 60)) / 1000);
                    
                    document.getElementById("countdown-<?php echo md5($drop['title']); ?>").innerHTML = d + "d " + h + "h " + m + "m " + s + "s ";
                    
                    if (distance < 0) {
                        clearInterval(x_<?php echo md5($drop['title']); ?>);
                        document.getElementById("countdown-<?php echo md5($drop['title']); ?>").innerHTML = "DROP IS LIVE!";
                    }
                }, 1000);
            </script>
        </div>
    <?php endforeach; else: ?>
        <p>No upcoming drops scheduled.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>