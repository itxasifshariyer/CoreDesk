<?php
require "auth.php";

$phpError = "";
$selectedRole = "admin";
$enteredId = "";

if (isset($_POST["login_btn"])) {
$selectedRole = isset($_POST["role"]) ? cleanInput($_POST["role"]) : "admin";
$enteredId = isset($_POST["userid"]) ? cleanInput($_POST["userid"]) : "";
$enteredPassword = isset($_POST["password"]) ? $_POST["password"] : "";

if ($enteredId === "" && $enteredPassword === "") {
$phpError = "Server Validation: Please enter both User ID and Password.";
} elseif ($enteredId === "") {
$phpError = "Server Validation: User ID cannot be empty.";
} elseif ($enteredPassword === "") {
$phpError = "Server Validation: Password cannot be empty.";
} elseif (!isValidUser($selectedRole, $enteredId, $phpUsers)) {
$phpError = "Server Validation: Invalid role or User ID format.";
} elseif (!credentialsMatch($selectedRole, $enteredId, $enteredPassword, $phpUsers)) {
$phpError = "Server Validation: User ID or Password does not match!";
} else {
$_SESSION["logged_in"] = true;
$_SESSION["role"] = $selectedRole;
$_SESSION["userid"] = $phpUsers[$selectedRole]["id"];
$_SESSION["username"] = $phpUsers[$selectedRole]["name"];

header("Location: " . $phpUsers[$selectedRole]["redirect"]);
exit();
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login to CoreDesk</title>
<link rel="stylesheet" href="login.css" />
</head>
<body>

<div class="login-card">
<h2>Login to CoreDesk</h2>

<div class="image-placeholder">
<img src="coredeskK.jpg" alt="CoreDesk Banner" />
</div>

<form method="POST" action="login.php" onsubmit="return handleLogin(event)" novalidate>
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
<?php echo $phpError; ?>
</p>

<button type="submit" name="login_btn" class="login-btn">Login</button>
</form>
</div>

<script src="login.js"></script>
</body>
</html>