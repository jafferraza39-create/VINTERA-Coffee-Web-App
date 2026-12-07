<?php
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// DELETE Coffee Product
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $del_id");
    header("Location: manage_products.php?msg=deleted");
    exit;
}

// CREATE or UPDATE Coffee Product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $image_url = trim($_POST['image_url']);

    if (!empty($_POST['edit_id'])) {
        $eid = (int)$_POST['edit_id'];
        $stmt = mysqli_prepare($conn, "UPDATE products SET category_id=?, name=?, description=?, price=?, image_url=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "issdsi", $category_id, $name, $description, $price, $image_url, $eid);
        mysqli_stmt_execute($stmt);
        header("Location: manage_products.php?msg=updated");
        exit;
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO products (category_id, name, description, price, image_url) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issds", $category_id, $name, $description, $price, $image_url);
        mysqli_stmt_execute($stmt);
        header("Location: manage_products.php?msg=added");
        exit;
    }
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $edit_id"));
}
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 class="category-title" style="margin-bottom:0;">Manage Coffee Menu</h2>
        <a href="index.php" style="color:var(--espresso-dark); font-weight:700;">&larr; Back to Orders</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">Menu item <?= htmlspecialchars($_GET['msg']) ?> successfully!</div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div style="background:#fff; padding:24px; border-radius:12px; border:1px solid var(--border-light); margin-bottom:35px;">
        <h3 style="margin-bottom:15px;"><?= $edit_product ? 'Edit Coffee Item' : 'Add New Coffee Item' ?></h3>
        <form method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
            <input type="hidden" name="edit_id" value="<?= $edit_product['id'] ?? '' ?>">
            
            <div class="form-group">
                <label>Coffee Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <?php
                    $cats = mysqli_query($conn, "SELECT * FROM categories");
                    while ($c = mysqli_fetch_assoc($cats)):
                    ?>
                        <option value="<?= $c['id'] ?>" <?= (isset($edit_product['category_id']) && $edit_product['category_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Price (PKR)</label>
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($edit_product['price'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="url" name="image_url" value="<?= htmlspecialchars($edit_product['image_url'] ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80') ?>" required>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Short Tasting Description</label>
                <input type="text" name="description" value="<?= htmlspecialchars($edit_product['description'] ?? '') ?>" required>
            </div>

            <div>
                <button type="submit" class="btn-primary"><?= $edit_product ? 'Update Coffee' : 'Add to Menu' ?></button>
            </div>
        </form>
    </div>

    <!-- All Products Table -->
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions (CRUD)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $all = mysqli_query($conn, "SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
            while ($p = mysqli_fetch_assoc($all)):
            ?>
            <tr>
                <td><img src="<?= htmlspecialchars($p['image_url']) ?>" width="55" height="55" style="object-fit:cover; border-radius:8px;"></td>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td><?= htmlspecialchars($p['cat_name']) ?></td>
                <td>Rs. <?= number_format($p['price']) ?></td>
                <td>
                    <a href="manage_products.php?edit=<?= $p['id'] ?>" style="color:var(--espresso-dark); font-weight:700; margin-right:12px;">Edit</a>
                    <a href="manage_products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this coffee item?')" style="color:var(--danger); font-weight:700;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>