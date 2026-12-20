<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Customers - CoreDesk</title>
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
<a href="index.php?page=customers" class="nav-item active">Manage Customers</a>
<a href="index.php?page=sales" class="nav-item">Sales Reports</a>
<a href="index.php?page=settings" class="nav-item">Settings</a>
</div>

<div class="sidebar-footer">
<button type="button" class="sidebar-logout" onclick="handleLogout()">
Logout
</button>
</div>
</div>

<div class="main-content">
<div class="page-header">
<h2>Manage Customers</h2>
<p class="welcome-text">
View registered buyers, manage membership tiers, and update account statuses.
</p>
</div>

<!-- Live MySQL KPI Cards -->
<div class="dashboard-cards">
<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Customers</span>
<span class="stat-value" id="custTotalCount"><?php echo $totalCount; ?> Users</span>
</div>
</div>

<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Active Accounts</span>
<span class="stat-value" id="custActiveCount"><?php echo $activeCount; ?> Active</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">VIP Members</span>
<span class="stat-value" id="custVipCount"><?php echo $vipCount; ?> VIPs</span>
</div>
</div>
</div>

<div class="content-panel">
<!-- Add Customer Form -->
<form class="customer-form" method="POST" action="index.php?page=customers" onsubmit="return validateCustomerDual(event)" novalidate>
<input
type="text"
id="custName"
name="cust_name"
placeholder="Full Name"
value="<?php echo htmlspecialchars($enteredCustName); ?>"
/>
<input
type="email"
id="custEmail"
name="cust_email"
placeholder="Email Address"
value="<?php echo htmlspecialchars($enteredCustEmail); ?>"
/>
<input
type="text"
id="custPhone"
name="cust_phone"
placeholder="Phone (e.g. 017...)"
value="<?php echo htmlspecialchars($enteredCustPhone); ?>"
/>

<select id="custTier" name="cust_tier">
<option value="Regular" <?php if ($selectedCustTier === "Regular") echo "selected"; ?>>Regular</option>
<option value="VIP" <?php if ($selectedCustTier === "VIP") echo "selected"; ?>>VIP</option>
<option value="Corporate" <?php if ($selectedCustTier === "Corporate") echo "selected"; ?>>Corporate</option>
</select>

<select id="custStatus" name="cust_status">
<option value="Active" <?php if ($selectedCustStatus === "Active") echo "selected"; ?>>Active</option>
<option value="Inactive" <?php if ($selectedCustStatus === "Inactive") echo "selected"; ?>>Inactive</option>
<option value="Blocked" <?php if ($selectedCustStatus === "Blocked") echo "selected"; ?>>Blocked</option>
</select>

<button type="submit" name="add_cust_btn" class="add-btn">+ Add Customer</button>
<p id="custFormMsg" class="<?php echo $custPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="grid-column: 1 / -1; <?php if ($custPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo htmlspecialchars($custPhpMsg); ?>
</p>
</form>

<!-- Search & Filter Form (queries MySQL) -->
<form class="table-controls sales-controls" method="GET" action="index.php">
<input type="hidden" name="page" value="customers" />
<input
type="text"
id="custSearch"
name="search"
class="search-input"
placeholder="Search by ID, name, email, or phone..."
value="<?php echo htmlspecialchars($searchQuery); ?>"
/>

<select id="custTierFilter" name="tier" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($tierFilter === "All") echo "selected"; ?>>All Tiers</option>
<option value="Regular" <?php if ($tierFilter === "Regular") echo "selected"; ?>>Regular</option>
<option value="VIP" <?php if ($tierFilter === "VIP") echo "selected"; ?>>VIP</option>
<option value="Corporate" <?php if ($tierFilter === "Corporate") echo "selected"; ?>>Corporate</option>
</select>

<select id="custStatusFilter" name="status" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($statusFilter === "All") echo "selected"; ?>>All Statuses</option>
<option value="Active" <?php if ($statusFilter === "Active") echo "selected"; ?>>Active</option>
<option value="Inactive" <?php if ($statusFilter === "Inactive") echo "selected"; ?>>Inactive</option>
<option value="Blocked" <?php if ($statusFilter === "Blocked") echo "selected"; ?>>Blocked</option>
</select>

<button type="submit" class="add-btn" style="padding: 9px 14px;">Search</button>
</form>

<!-- Live MySQL Customer Table -->
<table class="stock-table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Tier</th>
<th>Orders</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if (empty($customers)) { ?>
<tr>
<td colspan="8" style="text-align:center; color:#a99bc4;">No customers found.</td>
</tr>
<?php } else { ?>
<?php foreach ($customers as $cust) {
    $statusClass = "status-inactive";
    if ($cust["status"] === "Active") {
        $statusClass = "status-active";
    } elseif ($cust["status"] === "Inactive") {
        $statusClass = "status-leave";
    }
    $formId = "update_cust_" . $cust["cust_code"];
?>
<tr>
<td><?php echo htmlspecialchars($cust["cust_code"]); ?></td>
<td><?php echo htmlspecialchars($cust["full_name"]); ?></td>
<td><?php echo htmlspecialchars($cust["email"]); ?></td>
<td><?php echo htmlspecialchars($cust["phone"]); ?></td>
<td>
<select form="<?php echo $formId; ?>" name="cust_tier" class="inline-select">
<?php
$tiers = array("Regular", "VIP", "Corporate");
foreach ($tiers as $t) {
    $sel = ($cust["tier"] === $t) ? "selected" : "";
    echo '<option value="' . htmlspecialchars($t) . '" ' . $sel . '>' . htmlspecialchars($t) . '</option>';
}
?>
</select>
</td>
<td><?php echo intval($cust["orders_count"]); ?></td>
<td>
<select form="<?php echo $formId; ?>" name="cust_status" class="inline-select <?php echo $statusClass; ?>">
<?php
$statuses = array("Active", "Inactive", "Blocked");
foreach ($statuses as $st) {
    $sel = ($cust["status"] === $st) ? "selected" : "";
    echo '<option value="' . htmlspecialchars($st) . '" ' . $sel . '>' . htmlspecialchars($st) . '</option>';
}
?>
</select>
</td>
<td style="display:flex; gap:6px; align-items:center;">
<form id="<?php echo $formId; ?>" method="POST" action="index.php?page=customers" style="display:inline;">
<input type="hidden" name="cust_code" value="<?php echo htmlspecialchars($cust["cust_code"]); ?>" />
<button type="submit" name="update_cust_btn" class="add-btn" style="padding: 5px 10px; font-size: 12px;">Save</button>
</form>
<form method="POST" action="index.php?page=customers" style="display:inline;" onsubmit="return confirm('Delete customer <?php echo htmlspecialchars($cust["cust_code"]); ?>?');">
<input type="hidden" name="cust_code" value="<?php echo htmlspecialchars($cust["cust_code"]); ?>" />
<button type="submit" name="delete_cust_btn" class="delete-btn">Delete</button>
</form>
</td>
</tr>
<?php } ?>
<?php } ?>
</tbody>
</table>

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