<?php 
include 'firebase.php'; 
include 'header.php'; 
$products = fb_get('products');
?>

<div class="hero">
    <h1>LIMITED DROPS. ZERO RESTOCKS.</h1>
    <p>Elevate your fit with the latest oversized streetwear and Y2K fashion.</p>
    <a href="shop.php" class="btn" style="width: auto; padding: 15px 30px;">SHOP THE DROP</a>
</div>

<h2 style="margin-bottom: 20px;">Trending Now</h2>
<div class="grid">
    <?php
    if ($products) {
        $count = 0;
        foreach ($products as $id => $product) {
            if ($count >= 3) break;
            // SEO: Descriptive Alt Text used here
            echo '<a href="product.php?id=' . $id . '" class="card">';
            echo '<img src="' . htmlspecialchars($product['image_url']) . '" alt="' . htmlspecialchars($product['alt_text']) . '">';
            echo '<div class="card-content">';
            echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
            echo '<div class="price">₱' . number_format($product['price'], 2) . '</div>';
            echo '</div></a>';
            $count++;
        }
    }
    ?>
</div>

<?php include 'footer.php'; ?>