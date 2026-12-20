<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login to CoreDesk</title>
<link rel="stylesheet" href="public/login.css" />
</head>
<body>

<div class="login-card">
<h2>Login to CoreDesk</h2>

<div class="image-placeholder">
<img src="public/coredeskK.jpg" alt="CoreDesk Banner" />
</div>

<form method="POST" action="index.php?page=login" onsubmit="return handleLogin(event)" novalidate>
<div class="input-group">
<label for="role">Select Role:</label>
<select id="role" name="role">
<option value="admin" <?php if ($selectedRole === "admin") echo "selected"; ?>>Admin</option>
<option value="customer" <?php if ($selectedRole === "customer") echo "selected"; ?>>Customer</option>
<option value="salesperson" <?php if ($selectedRole === "salesperson") echo "selected"; ?>>Salesperson</option>
<option value="inventory" <?php if ($selectedRole === "inventory") echo "selected"; ?>>Inventory</option>
</select>
</div>

<div class="input-group">
<label for="userid">User ID:</label>
<input type="text" id="userid" name="userid" placeholder="Enter user ID" value="<?php echo htmlspecialchars($enteredId); ?>" />
</div>

<div class="input-group">
<label for="password">Password:</label>
<div class="password-wrapper">
<input type="password" id="password" name="password" placeholder="Enter Password" />
<span class="toggle-password" onclick="togglePassword()">👁</span>
</div>
</div>

<p id="loginErrorMsg" class="form-error-msg" <?php if ($phpError !== "") echo 'style="display:block;"'; ?>>
<?php echo htmlspecialchars($phpError); ?>
</p>

<button type="submit" name="login_btn" class="login-btn">Login</button>
</form>
</div>

<script src="public/login.js"></script>
</body>
</html>