<?php
require "../auth.php";
requireAdminLogin();

$shopPhpMsg = "";
$shopPhpSuccess = false;
$prefPhpMsg = "";
$prefPhpSuccess = false;
$secPhpMsg = "";
$secPhpSuccess = false;

$shopNameVal = "CoreDesk Computer Shop";
$shopEmailVal = "support@coredesk.com";
$shopPhoneVal = "+880 1700-000000";
$shopAddressVal = "IDB Bhaban, Agargaon, Dhaka";
$shopCurrencyVal = "Tk";
$shopTaxVal = "5";

$lowStockLimitVal = "5";
$warrantyPeriodVal = "12";
$lowStockAlertChecked = true;
$autoInvoiceChecked = true;

if (isset($_POST["save_shop_btn"])) {
$shopNameVal = isset($_POST["shop_name"]) ? cleanInput($_POST["shop_name"]) : "";
$shopEmailVal = isset($_POST["shop_email"]) ? cleanInput($_POST["shop_email"]) : "";
$shopPhoneVal = isset($_POST["shop_phone"]) ? cleanInput($_POST["shop_phone"]) : "";
$shopAddressVal = isset($_POST["shop_address"]) ? cleanInput($_POST["shop_address"]) : "";
$shopCurrencyVal = isset($_POST["shop_currency"]) ? cleanInput($_POST["shop_currency"]) : "Tk";
$shopTaxVal = isset($_POST["shop_tax"]) ? cleanInput($_POST["shop_tax"]) : "";

if ($shopNameVal === "") {
$shopPhpMsg = "Server Validation: Shop Name cannot be empty.";
} elseif ($shopEmailVal === "" || !filter_var($shopEmailVal, FILTER_VALIDATE_EMAIL)) {
$shopPhpMsg = "Server Validation: Please enter a valid Support Email address.";
} elseif ($shopPhoneVal === "") {
$shopPhpMsg = "Server Validation: Contact Phone cannot be empty.";
} elseif ($shopAddressVal === "") {
$shopPhpMsg = "Server Validation: Shop Address cannot be empty.";
} elseif ($shopTaxVal === "" || !is_numeric($shopTaxVal) || floatval($shopTaxVal) < 0 || floatval($shopTaxVal) > 100) {
$shopPhpMsg = "Server Validation: Default VAT / Tax must be between 0% and 100%.";
} else {
$shopPhpMsg = "Server Validation Passed: Shop information saved by PHP!";
$shopPhpSuccess = true;
}
}

if (isset($_POST["save_pref_btn"])) {
$lowStockLimitVal = isset($_POST["low_stock_limit"]) ? cleanInput($_POST["low_stock_limit"]) : "";
$warrantyPeriodVal = isset($_POST["warranty_period"]) ? cleanInput($_POST["warranty_period"]) : "";
$lowStockAlertChecked = isset($_POST["low_stock_alert_toggle"]);
$autoInvoiceChecked = isset($_POST["auto_invoice_toggle"]);

if ($lowStockLimitVal === "" || !is_numeric($lowStockLimitVal) || intval($lowStockLimitVal) < 1 || intval($lowStockLimitVal) > 50) {
$prefPhpMsg = "Server Validation: Low Stock Alert Threshold must be between 1 and 50 units.";
} elseif ($warrantyPeriodVal === "" || !is_numeric($warrantyPeriodVal) || intval($warrantyPeriodVal) < 0 || intval($warrantyPeriodVal) > 60) {
$prefPhpMsg = "Server Validation: Default Component Warranty must be between 0 and 60 months.";
} else {
$prefPhpMsg = "Server Validation Passed: Inventory & system preferences saved by PHP!";
$prefPhpSuccess = true;
}
}

if (isset($_POST["update_pass_btn"])) {
$currentPass = isset($_POST["current_password"]) ? $_POST["current_password"] : "";
$newPass = isset($_POST["new_password"]) ? $_POST["new_password"] : "";
$confirmPass = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

if ($currentPass === "") {
$secPhpMsg = "Server Validation: Current password is required.";
} elseif ($currentPass !== "123") {
$secPhpMsg = "Server Validation: Current password is incorrect!";
} elseif (strlen($newPass) < 3) {
$secPhpMsg = "Server Validation: New password must be at least 3 characters long.";
} elseif ($newPass !== $confirmPass) {
$secPhpMsg = "Server Validation: New password and confirm password do not match!";
} else {
$secPhpMsg = "Server Validation Passed: Admin password validated and updated by PHP!";
$secPhpSuccess = true;
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Settings - CoreDesk</title>
<link rel="stylesheet" href="../login.css" />
</head>
<body class="admin-layout">
<div class="top-header">
<div class="header-left">
<a href="admin.dashboard.php" class="brand-box">
<div class="brand-icon">💻</div>
<div class="brand-text">
<h1>CoreDesk</h1>
<span>Computer Shop</span>
</div>
</a>
<div class="header-divider"></div>
<span class="panel-title">Admin Dashboard Panel</span>
</div>

<div class="user-profile-trigger" onclick="goToAdminProfile()">
<div class="user-info">
<span class="user-role">Admin</span>
<span class="user-name"><?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo htmlspecialchars($_SESSION["userid"]); ?>)</span>
</div>
<div class="user-avatar">👤</div>
<span class="profile-chevron">▾</span>
</div>
</div>

<div class="app-body">
<div class="sidebar">
<div class="sidebar-nav">
<a href="admin.dashboard.php" class="nav-item">Dashboard</a>
<a href="productreports.php" class="nav-item">Product Reports</a>
<a href="admin.manageemployees.php" class="nav-item">Manage Employees</a>
<a href="managecustomers.php" class="nav-item">Manage Customers</a>
<a href="salesreports.php" class="nav-item">Sales Reports</a>
<a href="settings.php" class="nav-item active">Settings</a>
</div>

<div class="sidebar-footer">
<button type="button" class="sidebar-logout" onclick="handleLogout()">
Logout
</button>
</div>
</div>

<div class="main-content">
<div class="page-header">
<h2>Admin Settings</h2>
<p class="welcome-text">
Manage your computer shop details, inventory alerts, and admin security.
</p>
</div>

<div class="content-panel">
<form id="shopSettingsForm" class="settings-section" method="POST" action="settings.php" onsubmit="return validateShopSettingsDual(event)" novalidate>
<h3 class="section-title">Shop Information</h3>
<div class="settings-grid">
<div class="input-group">
<label for="shopName">Shop Name:</label>
<input type="text" id="shopName" name="shop_name" value="<?php echo htmlspecialchars($shopNameVal); ?>" />
</div>
<div class="input-group">
<label for="shopEmail">Support Email:</label>
<input type="email" id="shopEmail" name="shop_email" value="<?php echo htmlspecialchars($shopEmailVal); ?>" />
</div>
<div class="input-group">
<label for="shopPhone">Contact Phone:</label>
<input type="text" id="shopPhone" name="shop_phone" value="<?php echo htmlspecialchars($shopPhoneVal); ?>" />
</div>
<div class="input-group">
<label for="shopAddress">Shop Address:</label>
<input type="text" id="shopAddress" name="shop_address" value="<?php echo htmlspecialchars($shopAddressVal); ?>" />
</div>
<div class="input-group">
<label for="shopCurrency">Currency:</label>
<select id="shopCurrency" name="shop_currency">
<option value="Tk" <?php if ($shopCurrencyVal === "Tk") echo "selected"; ?>>BDT (Tk)</option>
<option value="$" <?php if ($shopCurrencyVal === "$") echo "selected"; ?>>USD ($)</option>
<option value="€" <?php if ($shopCurrencyVal === "€") echo "selected"; ?>>EUR (€)</option>
</select>
</div>
<div class="input-group">
<label for="shopTax">Default VAT / Tax (%):</label>
<input type="number" id="shopTax" name="shop_tax" value="<?php echo htmlspecialchars($shopTaxVal); ?>" min="0" max="100" step="0.5" />
</div>
</div>
<p id="shopSettingsMsg" class="<?php echo $shopPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="<?php if ($shopPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo $shopPhpMsg; ?>
</p>
<button type="submit" name="save_shop_btn" class="add-btn">Save Shop Info</button>
</form>

<form id="prefSettingsForm" class="settings-section" method="POST" action="settings.php" onsubmit="return validatePreferencesDual(event)" novalidate>
<h3 class="section-title">Inventory & System Preferences</h3>
<div class="settings-grid">
<div class="input-group">
<label for="lowStockLimit">Low Stock Alert Threshold (Units):</label>
<input type="number" id="lowStockLimit" name="low_stock_limit" value="<?php echo htmlspecialchars($lowStockLimitVal); ?>" min="1" max="50" />
</div>
<div class="input-group">
<label for="warrantyPeriod">Default Component Warranty (Months):</label>
<input type="number" id="warrantyPeriod" name="warranty_period" value="<?php echo htmlspecialchars($warrantyPeriodVal); ?>" min="0" max="60" />
</div>
</div>

<div class="checkbox-group">
<label class="checkbox-label">
<input type="checkbox" id="lowStockAlertToggle" name="low_stock_alert_toggle" <?php if ($lowStockAlertChecked) echo "checked"; ?> />
Show low stock warnings on Admin Dashboard
</label>
<label class="checkbox-label">
<input type="checkbox" id="autoInvoiceToggle" name="auto_invoice_toggle" <?php if ($autoInvoiceChecked) echo "checked"; ?> />
Auto-generate Order IDs for new sales
</label>
</div>
<p id="prefSettingsMsg" class="<?php echo $prefPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="<?php if ($prefPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo $prefPhpMsg; ?>
</p>
<button type="submit" name="save_pref_btn" class="add-btn">Save Preferences</button>
</form>

<form id="securitySettingsForm" class="settings-section" method="POST" action="settings.php" onsubmit="return validatePasswordDual(event)" novalidate>
<h3 class="section-title">Admin Account Security</h3>
<div class="settings-grid">
<div class="input-group">
<label for="adminIdDisplay">Admin User ID:</label>
<input type="text" id="adminIdDisplay" value="<?php echo htmlspecialchars($_SESSION["userid"]); ?>" readonly class="readonly-input" />
</div>
<div class="input-group">
<label for="currentPassword">Current Password:</label>
<input type="password" id="currentPassword" name="current_password" placeholder="Enter current password" />
</div>
<div class="input-group">
<label for="newPassword">New Password:</label>
<input type="password" id="newPassword" name="new_password" placeholder="Enter new password" />
</div>
<div class="input-group">
<label for="confirmPassword">Confirm New Password:</label>
<input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm new password" />
</div>
</div>
<p id="securitySettingsMsg" class="<?php echo $secPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="<?php if ($secPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo $secPhpMsg; ?>
</p>
<button type="submit" name="update_pass_btn" class="add-btn">Update Password</button>
</form>

<div class="settings-section danger-zone">
<h3 class="section-title">Data Management</h3>
<p class="danger-text">
Reset all saved employees, sales records, products, and settings back to the default dummy data.
</p>
<button type="button" class="delete-btn" onclick="resetAllData()">Reset Demo Data</button>
</div>

<div class="action-footer">
<a href="admin.dashboard.php" class="back-btn">← Back to Admin Dashboard</a>
</div>
</div>
</div>
</div>

<div class="app-footer">
<span>© 2026 CoreDesk Computer Shop. All Rights Reserved.</span>
<span>Admin Dashboard Panel</span>
</div>

<script src="../login.js"></script>
</body>
</html>