<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Settings - CoreDesk</title>
<link rel="stylesheet" href="public/login.css" />
</head>
<body class="admin-layout">
<div class="top-header">
<div class="header-left">
<a href="index.php?page=dashboard" class="brand-box">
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
<a href="index.php?page=dashboard" class="nav-item">Dashboard</a>
<a href="index.php?page=products" class="nav-item">Product Reports</a>
<a href="index.php?page=employees" class="nav-item">Manage Employees</a>
<a href="index.php?page=customers" class="nav-item">Manage Customers</a>
<a href="index.php?page=sales" class="nav-item">Sales Reports</a>
<a href="index.php?page=settings" class="nav-item active">Settings</a>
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
<form id="shopSettingsForm" class="settings-section" method="POST" action="index.php?page=settings" onsubmit="return validateShopSettingsDual(event)" novalidate>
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
<?php echo htmlspecialchars($shopPhpMsg); ?>
</p>
<button type="submit" name="save_shop_btn" class="add-btn">Save Shop Info</button>
</form>

<form id="prefSettingsForm" class="settings-section" method="POST" action="index.php?page=settings" onsubmit="return validatePreferencesDual(event)" novalidate>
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
<?php echo htmlspecialchars($prefPhpMsg); ?>
</p>
<button type="submit" name="save_pref_btn" class="add-btn">Save Preferences</button>
</form>

<form id="securitySettingsForm" class="settings-section" method="POST" action="index.php?page=settings" onsubmit="return validatePasswordDual(event)" novalidate>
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
<?php echo htmlspecialchars($secPhpMsg); ?>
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
<a href="index.php?page=dashboard" class="back-btn">← Back to Admin Dashboard</a>
</div>
</div>
</div>
</div>

<div class="app-footer">
<span>© 2026 CoreDesk Computer Shop. All Rights Reserved.</span>
<span>Admin Dashboard Panel</span>
</div>

<script src="public/login.js"></script>
</body>
</html>