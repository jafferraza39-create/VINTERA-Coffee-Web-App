<?php
require_once __DIR__ . '/db.php';
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['qty'];
}
// Build an app-root URL path so assets and links work from nested pages.
$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (basename($base_path) === 'admin') {
    $base_path = rtrim(dirname($base_path), '/');
}
$base_path .= '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VINTERA | Artisanal Coffee & Roastery</title>
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css?v=3">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<nav class="navbar">
    <a href="<?= $base_path ?>index.php" class="brand-logo">
        <div>VINTERA<span>Specialty Coffee</span></div>
    </a>

    <div class="nav-links">
        <a href="<?= $base_path ?>index.php">Menu</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="<?= $base_path ?>admin/index.php" style="color: var(--caramel-gold);">Admin Panel</a>
            <?php else: ?>
                <a href="<?= $base_path ?>my_orders.php">My Orders</a>
            <?php endif; ?>
            <a href="<?= $base_path ?>logout.php">Logout (<?= htmlspecialchars(explode(' ', $_SESSION['full_name'])[0]) ?>)</a>
        <?php else: ?>
            <a href="<?= $base_path ?>login.php">Login</a>
            <a href="<?= $base_path ?>register.php">Register</a>
        <?php endif; ?>

        <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
            <button class="cart-trigger-btn" id="openCartBtn">
                Cart (<span id="navCartCount"><?= $cart_count ?></span>)
            </button>
        <?php endif; ?>
    </div>
</nav>

<!-- Slide-out Cart Drawer -->
<div class="cart-overlay" id="cartOverlay"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <h3>Your Coffee Bag</h3>
        <button class="close-cart" id="closeCartBtn">&times;</button>
    </div>
    <div class="cart-items-box" id="cartItemsContainer">
        <!-- Loaded dynamically via jQuery AJAX -->
    </div>
    <div class="cart-footer">
        <div style="display:flex; justify-content:space-between; font-weight:700; font-size:1.1rem; margin-bottom:14px;">
            <span>Subtotal:</span>
            <span id="cartSubtotal">Rs. 0</span>
        </div>
        <a href="<?= $base_path ?>checkout.php" class="btn-primary" id="checkoutLink">Proceed to Checkout</a>
    </div>
</div>

<div id="toast">Added to bag!</div>
<script>const BASE_PATH = "<?= $base_path ?>";</script>