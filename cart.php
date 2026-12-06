<?php 
include 'firebase.php'; 
include 'header.php'; 

// Handle Remove Item
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<h2>Shopping Cart</h2>
<div style="background: #fff; padding: 20px; border-radius: 8px; margin-top: 20px;">
    <?php if (!empty($_SESSION['cart'])): ?>
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #ccc;">
                <th>Item</th><th>Size</th><th>Price</th><th>Action</th>
            </tr>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px 0;"><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['size']); ?></td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td><a href="cart.php?remove=<?php echo $id; ?>" style="color: red;">Remove</a></td>
                </tr>
                <?php $total += $item['price']; ?>
            <?php endforeach; ?>
        </table>
        <h3 style="text-align: right; margin-top: 20px;">Total: ₱<?php echo number_format($total, 2); ?></h3>
        <a href="checkout.php" class="btn" style="width: auto; float: right; padding: 10px 20px;">Proceed to Checkout</a>
        <div style="clear: both;"></div>
    <?php else: ?>
        <p>Your cart is empty. <a href="shop.php">Shop now</a>.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>