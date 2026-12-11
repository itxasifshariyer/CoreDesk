<?php
require "../auth.php";
requireAdminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Dashboard - CoreDesk</title>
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
<a href="admin.dashboard.php" class="nav-item active">Dashboard</a>
<a href="productreports.php" class="nav-item">Product Reports</a>
<a href="admin.manageemployees.php" class="nav-item">Manage Employees</a>
<a href="managecustomers.php" class="nav-item">Manage Customers</a>
<a href="salesreports.php" class="nav-item">Sales Reports</a>
<a href="settings.php" class="nav-item">Settings</a>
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
<span class="stat-value">44 Units</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Active Customers</span>
<span class="stat-value">5 Users</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">Pending Orders</span>
<span class="stat-value">2 Orders</span>
</div>
</div>
</div>

<div class="content-panel">
<div class="panel-header">
<h3 class="section-title">Low Stock Alert Preview</h3>
<a href="productreports.php" class="view-all-btn">View All →</a>
</div>

<table class="stock-table">
<thead>
<tr>
<th>Component Name</th>
<th>Category</th>
<th>Remaining Stock</th>
</tr>
</thead>
<tbody>
<tr>
<td>NVIDIA RTX 4070 GPU</td>
<td>Graphics Card</td>
<td><span class="badge-low">3 Units (Low)</span></td>
</tr>
<tr>
<td>Vengeance DDR5 32GB (2X16GB)</td>
<td>Memory</td>
<td><span class="badge-low">3 Units (Low)</span></td>
</tr>
</tbody>
</table>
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