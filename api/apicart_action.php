<?php
require_once '../includes/db.php';

$action = $_POST['action'] ?? '';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($action === 'add' && $id > 0) {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, price FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($product = mysqli_fetch_assoc($result)) {
            $_SESSION['cart'][$id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'qty' => 1
            ];
        }
    }
}

if ($action === 'update' && $id > 0 && isset($_SESSION['cart'][$id])) {
    $change = (int)($_POST['change'] ?? 0);
    $_SESSION['cart'][$id]['qty'] += $change;
    if ($_SESSION['cart'][$id]['qty'] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

// Build cart HTML and totals
$html = '';
$subtotal = 0;
$total_qty = 0;

if (empty($_SESSION['cart'])) {
    $html = '<p style="text-align:center; color:#777; margin-top:40px;">Your coffee bag is empty.<br>Explore our freshly roasted menu!</p>';
} else {
    foreach ($_SESSION['cart'] as $item) {
        $line_total = $item['price'] * $item['qty'];
        $subtotal += $line_total;
        $total_qty += $item['qty'];

        $html .= '
        <div class="cart-item">
            <div>
                <strong>' . htmlspecialchars($item['name']) . '</strong><br>
                <small style="color:#6E625B;">Rs. ' . number_format($item['price']) . ' each</small>
            </div>
            <div class="qty-controls">
                <button class="qty-btn qty-update" data-id="' . $item['id'] . '" data-change="-1">-</button>
                <span>' . $item['qty'] . '</span>
                <button class="qty-btn qty-update" data-id="' . $item['id'] . '" data-change="1">+</button>
            </div>
        </div>';
    }
}

echo json_encode([
    'status' => 'success',
    'html' => $html,
    'subtotal' => $subtotal,
    'total_qty' => $total_qty
]);
?>