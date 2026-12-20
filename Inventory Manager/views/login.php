<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to CoreDesk</title>
    <link rel="stylesheet" href="Assets/login.css">
</head>
<body>
    <div class="login-card">
        <h2>Login to CoreDesk</h2>
        <div class="image-placeholder">
            <img src="pics/coredesk-banner.png" alt="CoreDesk Banner">
        </div>

        <?php if ($error !== ""): ?>
            <p class="error"><?php echo e($error); ?></p>
        <?php endif; ?>

        <form method="post" action="<?php echo e(url('login')); ?>">
            <div class="input-group">
                <label for="role">Select Role:</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="customer">Customer</option>
                    <option value="salesperson">Salesperson</option>
                    <option value="inventory">Inventory Manager</option>
                </select>
            </div>

            <div class="input-group">
                <label for="userid">User ID:</label>
                <input type="text" id="userid" name="userid" placeholder="Enter user ID" value="<?php echo e($remembered_id ?? ''); ?>" required>
            </div>

            <div class="input-group">
                <label for="password">Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁</span>
                </div>
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember_me" <?php echo !empty($is_remembered) ? "checked" : ""; ?>>
                    Remember my User ID
                </label>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

    <script src="Assets/main.js"></script>
</body>
</html>
