<?php
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

// Allow customer to cancel a Pending order (CRUD: Update/Delete)
if (isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];
    mysqli_query($conn, "UPDATE orders SET status = 'Cancelled' WHERE id = $cancel_id AND user_id = $uid AND status = 'Pending'");
    header("Location: my_orders.php?cancelled=1");
    exit;
}
?>

<div class="container">
    <h2 class="category-title">My Coffee Orders</h2>

    <?php if (isset($_GET['placed'])): ?>
        <div class="alert alert-success">Order placed successfully! Our baristas are preparing your coffee.</div>
    <?php endif; ?>
    <?php if (isset($_GET['cancelled'])): ?>
        <div class="alert alert-danger">Order has been cancelled.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Items</th>
                <th>Total</th>
                <th>Address</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid ORDER BY id DESC");
            while ($ord = mysqli_fetch_assoc($orders)):
                $oid = $ord['id'];
                $items_res = mysqli_query($conn, "SELECT oi.quantity, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $oid");
                $item_list = [];
                while ($it = mysqli_fetch_assoc($items_res)) {
                    $item_list[] = $it['name'] . ' (x' . $it['quantity'] . ')';
                }
            ?>
            <tr>
                <td><strong>#VNT-<?= $oid ?></strong></td>
                <td><?= htmlspecialchars(implode(', ', $item_list)) ?></td>
                <td>Rs. <?= number_format($ord['total_amount']) ?></td>
                <td><?= htmlspecialchars($ord['delivery_address']) ?></td>
                <td><strong><?= htmlspecialchars($ord['status']) ?></strong></td>
                <td>
                    <?php if ($ord['status'] === 'Pending'): ?>
                        <a href="my_orders.php?cancel_id=<?= $oid ?>" onclick="return confirm('Cancel this order?')" style="color:var(--danger); font-weight:600;">Cancel</a>
                    <?php else: ?>
                        <span style="color:#888;">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>