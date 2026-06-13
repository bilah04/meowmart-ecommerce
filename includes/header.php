<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeowMart</title>
    <link rel="stylesheet" href="/MeowMart/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">
            <a href="/MeowMart/customer/index.php" style="text-decoration: none; color: inherit;">
            <h2>MeowMart</h2>
            </a>
        </div>

        <ul class="nav-links">
            <li><a href="/MeowMart/customer/index.php">Home</a></li>
            <li><a href="/MeowMart/customer/shop.php">Shop</a></li>
            <li><a href="/MeowMart/customer/meow.php">Meow</a></li>
            <li><a href="/MeowMart/customer/contact.php">Contact</a></li>
        </ul>

        <div class="nav-right">
            <form action="/MeowMart/customer/shop.php" method="GET" class="search-form">
            <input class="search-box" type="text" name="search" placeholder="Search...">
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <a href="#">
                <i class="bi bi-person"></i>
            </a>
            <a href="#" class="cart-icon-container">
                <i class="bi bi-bag"></i>
                <?php 
                $cart_count = 0;
                if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    $cart_count = array_sum($_SESSION['cart']);
                }
                if ($cart_count > 0):
                ?>
                    <span class="cart-count-badge"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </nav>
</header>