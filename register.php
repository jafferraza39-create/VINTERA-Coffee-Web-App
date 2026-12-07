<?php
include 'includes/header.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-Side Validation
    if (strlen($full_name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || empty($address)) {
        $error = "Please fill all fields properly. Password must be at least 6 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $hashed, $phone, $address);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Account created successfully! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<div class="form-card">
    <h2 style="font-family:'Playfair Display',serif; margin-bottom:6px;">Join VINTERA</h2>
    <p style="color:var(--text-muted); margin-bottom:20px; font-size:0.9rem;">Create an account to order freshly roasted coffee.</p>

    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="login.php">Login here</a></div><?php endif; ?>

    <form method="POST" id="registerForm" novalidate>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" id="full_name" required>
            <span class="error-msg" id="nameErr"></span>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" id="email" required>
            <span class="error-msg" id="emailErr"></span>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" id="phone" placeholder="0300-1234567" required>
            <span class="error-msg" id="phoneErr"></span>
        </div>
        <div class="form-group">
            <label>Delivery Address</label>
            <textarea name="address" id="address" rows="2" required></textarea>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password" required>
            <span class="error-msg" id="passErr"></span>
        </div>
        <button type="submit" class="btn-primary">Create Account</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>