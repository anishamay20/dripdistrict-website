<?php 
include 'firebase.php'; 
include 'header.php'; 

// Process Checkout
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = "ORD-" . rand(1000, 9999);
    $orderData = [
        'order_id' => $order_id,
        'customer_name' => $_POST['name'],
        'address' => $_POST['address'],
        'payment_method' => $_POST['payment'],
        'items' => $_SESSION['cart'],
        'status' => 'Processing'
    ];
    
    // Save order to Firebase under 'orders' node
    fb_put('orders/' . $order_id, $orderData);
    
    // Clear cart
    unset($_SESSION['cart']);
    
    echo "<script>alert('Order placed! Your Tracking ID is: " . $order_id . "'); window.location.href='tracking.php?id=" . $order_id . "';</script>";
}
?>

<h2>Checkout</h2>
<div style="background: #fff; padding: 30px; border-radius: 8px; max-width: 600px; margin: 20px auto;">
    <form method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="name" required style="width: 100%; padding: 10px; margin-bottom: 15px;"><br>
        
        <label>Complete Address:</label><br>
        <textarea name="address" required style="width: 100%; padding: 10px; margin-bottom: 15px;"></textarea><br>
        
        <label>Payment Method:</label><br>
        <div style="margin-bottom: 15px;">
            <input type="radio" name="payment" value="GCash" required> GCash <br>
            <input type="radio" name="payment" value="Maya"> Maya <br>
            <input type="radio" name="payment" value="Cash on Delivery"> Cash on Delivery <br>
        </div>
        
        <button type="submit" class="btn">Place Order</button>
    </form>
</div>

<?php include 'footer.php'; ?>