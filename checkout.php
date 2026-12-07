<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$delivery_fee = 150;
$grand_total = $subtotal + $delivery_fee;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['delivery_address'] ?? '');
    $notes = trim($_POST['order_notes'] ?? '');
    $uid = (int)$_SESSION['user_id'];

    if (!empty($address)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, total_amount, delivery_address, order_notes) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "idss", $uid, $grand_total, $address, $notes);
        if (mysqli_stmt_execute($stmt)) {
            $order_id = mysqli_insert_id($conn);

            $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                mysqli_stmt_bind_param($item_stmt, "iiid", $order_id, $item['id'], $item['qty'], $item['price']);
                mysqli_stmt_execute($item_stmt);
            }

            $_SESSION['cart'] = []; // Clear cart after order
            header("Location: my_orders.php?placed=1");
            exit;
        }
    }
}
?>

<div class="container" style="max-width: 750px;">
    <h2 class="category-title">Complete Your Order</h2>
    <div style="background:#fff; padding:25px; border-radius:14px; border:1px solid var(--border-light);">
        <h3 style="margin-bottom:15px;">Order Summary</h3>
        <?php foreach ($_SESSION['cart'] as $item): ?>
            <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f0eae1;">
                <span><?= htmlspecialchars($item['name']) ?> &times; <?= $item['qty'] ?></span>
                <strong>Rs. <?= number_format($item['price'] * $item['qty']) ?></strong>
            </div>
        <?php endforeach; ?>
        <div style="display:flex; justify-content:space-between; padding:10px 0; color:var(--text-muted);">
            <span>Delivery Charges</span>
            <span>Rs. <?= $delivery_fee ?></span>
        </div>
        <div style="display:flex; justify-content:space-between; padding:12px 0; font-size:1.2rem; font-weight:700; border-top:2px solid var(--espresso-dark);">
            <span>Total Payable (Cash on Delivery)</span>
            <span>Rs. <?= number_format($grand_total) ?></span>
        </div>

        <form method="POST" style="margin-top:25px;">
            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="delivery_address" rows="2" required><?= htmlspecialchars($_SESSION['address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Barista Instructions (Optional - e.g., Extra hot, less sugar, oat milk)</label>
                <input type="text" name="order_notes" placeholder="Any special coffee notes...">
            </div>
            <button type="submit" class="btn-primary">Place Coffee Order</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>