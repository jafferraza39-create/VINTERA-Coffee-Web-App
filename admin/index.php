<?php
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Update Order Status (CRUD: Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $oid = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $oid);
    mysqli_stmt_execute($stmt);
}

$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) AS s FROM orders WHERE status != 'Cancelled'"))['s'] ?? 0;
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h2 class="category-title" style="margin-bottom:0;">VINTERA Admin Dashboard</h2>
        <a href="manage_products.php" class="btn-primary" style="width:auto; padding:10px 20px;">+ Manage Coffee Menu (CRUD)</a>
    </div>

    <!-- Summary Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:35px;">
        <div style="background:#fff; padding:22px; border-radius:12px; border-left:5px solid var(--caramel-gold);">
            <small style="color:var(--text-muted);">Total Orders</small>
            <h2><?= $total_orders ?></h2>
        </div>
        <div style="background:#fff; padding:22px; border-radius:12px; border-left:5px solid var(--espresso-dark);">
            <small style="color:var(--text-muted);">Total Revenue</small>
            <h2>Rs. <?= number_format($total_revenue) ?></h2>
        </div>
        <div style="background:#fff; padding:22px; border-radius:12px; border-left:5px solid var(--success);">
            <small style="color:var(--text-muted);">Active Coffee Items</small>
            <h2><?= $total_products ?></h2>
        </div>
    </div>

    <h3 style="margin-bottom:15px;">Customer Orders</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Notes</th>
                <th>Current Status</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT o.*, u.full_name, u.phone FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC");
            while ($row = mysqli_fetch_assoc($res)):
            ?>
            <tr>
                <td>#VNT-<?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?><br><small><?= htmlspecialchars($row['phone']) ?></small></td>
                <td>Rs. <?= number_format($row['total_amount']) ?></td>
                <td><?= htmlspecialchars($row['order_notes'] ?: '-') ?></td>
                <td><strong><?= htmlspecialchars($row['status']) ?></strong></td>
                <td>
                    <form method="POST" style="display:flex; gap:8px;">
                        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                        <select name="status" style="padding:6px; border-radius:6px;">
                            <?php foreach (['Pending', 'Brewing', 'Out for Delivery', 'Delivered', 'Cancelled'] as $st): ?>
                                <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-add-cart">Save</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>