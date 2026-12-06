<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = "DripDistrict | Trendy Streetwear & Limited Drops";
$meta_desc = "Shop the latest oversized apparel, Y2K fashion, and exclusive hype clothing in the Philippines.";

// Dynamic SEO based on page
if ($current_page == 'shop.php') {
    $page_title = "Shop All Streetwear | DripDistrict";
    $meta_desc = "Browse our full collection of oversized hoodies, cargo pants, and graphic tees. Limited stocks available.";
} elseif ($current_page == 'drop_calendar.php') {
    $page_title = "Upcoming Drops | Limited Edition Streetwear - DripDistrict";
    $meta_desc = "Check the countdown for our next exclusive streetwear drop. Don't miss out on the hype.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Technical SEO: Mobile-First Viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- On-Page SEO: Meta Description -->
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">DRIPDISTRICT</a>
            <nav>
                <a href="shop.php">Shop All</a>
                <a href="drop_calendar.php">Drop Calendar</a>
                <a href="lookbook.php">Lookbook</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="cart.php" style="color: var(--primary);">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
            </nav>
        </div>
    </header>
    
    <!-- Scrolling Marquee (From your proposal) -->
    <div style="background: var(--primary); color: var(--dark); padding: 10px 0; overflow: hidden; white-space: nowrap; font-weight: bold; text-align: center;">
        <marquee behavior="scroll" direction="left">🔥 NEW DROP: WINTER STREETWEAR COLLECTION 2024 - LIMITED STOCKS ONLY 🔥</marquee>
    </div>

    <main class="container">