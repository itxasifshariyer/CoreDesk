<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Dashboard - CoreDesk</title>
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
<a href="index.php?page=dashboard" class="nav-item active">Dashboard</a>
<a href="index.php?page=products" class="nav-item">Product Reports</a>
<a href="index.php?page=employees" class="nav-item">Manage Employees</a>
<a href="index.php?page=customers" class="nav-item">Manage Customers</a>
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
<h2>Dashboard</h2>
<p class="welcome-text">
Welcome back, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>! Here is your computer shop overview.
</p>
</div>

<div class="dashboard-cards">
<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Stock Items</span>
<span class="stat-value"><?php echo intval($totalStockUnits); ?> Units</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Active Customers</span>
<span class="stat-value"><?php echo intval($activeCustomers); ?> Users</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">Pending Orders</span>
<span class="stat-value"><?php echo intval($pendingOrders); ?> Orders</span>
</div>
</div>
</div>

<div class="content-panel">
<div class="panel-header">
<h3 class="section-title">Low Stock Alert Preview</h3>
<a href="index.php?page=products" class="view-all-btn">View All →</a>
</div>

<?php if (!$showLowStockAlert): ?>
<p style="color: #b8a8db; font-size: 13px; padding: 12px 0;">
Low stock warnings are currently disabled in Settings.
</p>
<?php else: ?>
<table class="stock-table">
<thead>
<tr>
<th>Component Name</th>
<th>Category</th>
<th>Remaining Stock</th>
</tr>
</thead>
<tbody>
<?php if (empty($lowStockProducts)): ?>
<tr>
<td colspan="3" style="text-align: center; color: #a99bc4;">
All products are above the low stock threshold (<?php echo intval($lowStockLimit); ?> units).
</td>
</tr>
<?php else: ?>
<?php foreach ($lowStockProducts as $item): ?>
<tr>
<td><?php echo htmlspecialchars($item["name"]); ?></td>
<td><?php echo htmlspecialchars($item["category"]); ?></td>
<td>
<span class="badge-low">
<?php echo intval($item["stock"]); ?> Unit<?php echo intval($item["stock"]) === 1 ? '' : 's'; ?>
(<?php echo intval($item["stock"]) <= 0 ? 'Out of Stock' : 'Low'; ?>)
</span>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
<?php endif; ?>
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