<?php 
include 'firebase.php'; 
include 'header.php'; 
$products = fb_get('products');
$filter = isset($_GET['category']) ? $_GET['category'] : 'All';
?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap;">
    <h2>Shop All</h2>
    <div>
        <strong>Filters: </strong>
        <a href="shop.php?category=All" style="margin-right: 10px; color: #333;">All</a>
        <a href="shop.php?category=Hoodies" style="margin-right: 10px; color: #333;">Hoodies</a>
        <a href="shop.php?category=Pants" style="margin-right: 10px; color: #333;">Pants</a>
        <a href="shop.php?category=Tees" style="color: #333;">Tees</a>
    </div>
</div>

<div class="grid">
    <?php
    if ($products) {
        foreach ($products as $id => $product) {
            if ($filter != 'All' && $product['category'] != $filter) continue;
            
            echo '<a href="product.php?id=' . $id . '" class="card">';
            echo '<img src="' . htmlspecialchars($product['image_url']) . '" alt="' . htmlspecialchars($product['alt_text']) . '">';
            echo '<div class="card-content">';
            echo '<span style="font-size:12px; color:#888;">' . htmlspecialchars($product['category']) . '</span>';
            echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
            echo '<div class="price">₱' . number_format($product['price'], 2) . '</div>';
            echo '</div></a>';
        }
    }
    ?>
</div>

<?php include 'footer.php'; ?>