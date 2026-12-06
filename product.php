<?php 
include 'firebase.php'; 
include 'header.php'; 

$id = isset($_GET['id']) ? $_GET['id'] : '';
$product = fb_get('products/' . $id);

if (!$product) {
    echo "<h2>Product not found.</h2>";
    include 'footer.php';
    exit;
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][$id] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'size' => $_POST['size']
    ];
    echo "<script>alert('Added to cart!'); window.location.href='cart.php';</script>";
}
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; background: #fff; padding: 30px; border-radius: 8px;">
    <div>
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['alt_text']); ?>" style="width: 100%; border-radius: 8px;">
    </div>
    <div>
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <h3 style="color: var(--primary); margin: 10px 0;">₱<?php echo number_format($product['price'], 2); ?></h3>
        <p style="margin-bottom: 20px;"><?php echo htmlspecialchars($product['description']); ?></p>

        <form method="POST">
            <!-- Size Recommender Tool (Simple JS implementation) -->
            <div style="background: #f0f0f0; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <strong>Size Recommender:</strong>
                <p style="font-size: 13px; margin-bottom: 10px;">Enter your height and weight to find your fit.</p>
                <input type="number" id="height" placeholder="Height (cm)" style="padding: 5px; width: 100px;">
                <input type="number" id="weight" placeholder="Weight (kg)" style="padding: 5px; width: 100px;">
                <button type="button" onclick="recommendSize()" style="padding: 5px 10px; cursor: pointer;">Get Size</button>
                <p id="size-result" style="color: green; font-weight: bold; margin-top: 5px;"></p>
            </div>

            <label>Select Size:</label>
            <select name="size" required style="padding: 10px; width: 100%; margin-bottom: 15px;">
                <option value="S">Small</option>
                <option value="M">Medium</option>
                <option value="L">Large</option>
                <option value="XL">X-Large</option>
            </select>
            
            <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
        </form>

        <!-- Size Chart -->
        <details style="margin-top: 20px;">
            <summary style="cursor: pointer; font-weight: bold;">View Size Chart</summary>
            <table style="width: 100%; margin-top: 10px; text-align: left; border-collapse: collapse;">
                <tr style="background: #eee;"><th>Size</th><th>Chest (in)</th><th>Length (in)</th></tr>
                <tr><td>S</td><td>38</td><td>26</td></tr>
                <tr><td>M</td><td>40</td><td>27</td></tr>
                <tr><td>L</td><td>42</td><td>28</td></tr>
                <tr><td>XL</td><td>44</td><td>29</td></tr>
            </table>
        </details>
    </div>
</div>

<script>
function recommendSize() {
    let h = document.getElementById('height').value;
    let w = document.getElementById('weight').value;
    let result = "Medium (M)";
    if (h < 165 || w < 55) result = "Small (S)";
    if (h > 175 || w > 75) result = "Large (L)";
    if (h > 182 || w > 90) result = "X-Large (XL)";
    document.getElementById('size-result').innerText = "We recommend: " + result;
}
</script>

<?php include 'footer.php'; ?>