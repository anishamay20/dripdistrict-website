<?php include 'header.php'; ?>

<h2>Track Your Order</h2>
<div style="background: #fff; padding: 30px; border-radius: 8px; max-width: 500px; margin: 20px auto; text-align: center;">
    <form method="GET">
        <input type="text" name="id" placeholder="Enter Tracking ID (e.g., ORD-1234)" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
        <button type="submit" class="btn">Track Order</button>
    </form>
    
    <?php
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        include 'firebase.php';
        $order = fb_get('orders/' . $id);
        
        if ($order) {
            echo "<div style='margin-top: 20px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; text-align: left;'>";
            echo "<h3>Order Status: <span style='color: green;'>" . $order['status'] . "</span></h3>";
            echo "<p><strong>Name:</strong> " . htmlspecialchars($order['customer_name']) . "</p>";
            echo "<p><strong>Payment:</strong> " . htmlspecialchars($order['payment_method']) . "</p>";
            echo "</div>";
        } else {
            echo "<p style='color: red; margin-top: 20px;'>Order not found. Please check your ID.</p>";
        }
    }
    ?>
</div>

<?php include 'footer.php'; ?>