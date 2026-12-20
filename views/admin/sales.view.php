<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Sales Reports - CoreDesk</title>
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
<a href="index.php?page=sales" class="nav-item active">Sales Reports</a>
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
<h2>Sales Reports</h2>
<p class="welcome-text">
Track shop revenue, filter transactions, and record new sales.
</p>
</div>

<!-- Live MySQL KPI Cards -->
<div class="dashboard-cards">
<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Total Revenue</span>
<span class="stat-value" id="totalRevenue"><?php echo htmlspecialchars($currency); ?> <?php echo number_format($totalRevenue, 2); ?></span>
</div>
</div>

<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Transactions</span>
<span class="stat-value" id="totalTransactions"><?php echo $totalTransactions; ?> Orders</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Units Sold</span>
<span class="stat-value" id="totalUnitsSold"><?php echo $totalUnitsSold; ?> Units</span>
</div>
</div>
</div>

<div class="content-panel">
<!-- Record New Sale Form -->
<form class="sales-form" method="POST" action="index.php?page=sales" onsubmit="return validateSaleDual(event)" novalidate>
<input
type="text"
id="saleCustomer"
name="sale_customer"
placeholder="Customer Name"
value="<?php echo htmlspecialchars($enteredSaleCustomer); ?>"
/>
<input
type="text"
id="saleProduct"
name="sale_product"
placeholder="Product (e.g. RTX 4070)"
value="<?php echo htmlspecialchars($enteredSaleProduct); ?>"
/>

<select id="saleCategory" name="sale_category">
<option value="Graphics Card" <?php if ($selectedSaleCategory === "Graphics Card") echo "selected"; ?>>Graphics Card</option>
<option value="Processor" <?php if ($selectedSaleCategory === "Processor") echo "selected"; ?>>Processor</option>
<option value="Memory" <?php if ($selectedSaleCategory === "Memory") echo "selected"; ?>>Memory</option>
<option value="Storage" <?php if ($selectedSaleCategory === "Storage") echo "selected"; ?>>Storage</option>
<option value="Accessories" <?php if ($selectedSaleCategory === "Accessories") echo "selected"; ?>>Accessories</option>
</select>

<input
type="number"
id="saleQty"
name="sale_qty"
placeholder="Qty"
min="1"
value="<?php echo htmlspecialchars($enteredSaleQty); ?>"
/>
<input
type="number"
id="saleAmount"
name="sale_amount"
placeholder="Total (Tk)"
min="1"
step="0.01"
value="<?php echo htmlspecialchars($enteredSaleAmount); ?>"
/>

<select id="saleStatus" name="sale_status">
<option value="Paid" <?php if ($selectedSaleStatus === "Paid") echo "selected"; ?>>Paid</option>
<option value="Pending" <?php if ($selectedSaleStatus === "Pending") echo "selected"; ?>>Pending</option>
<option value="Refunded" <?php if ($selectedSaleStatus === "Refunded") echo "selected"; ?>>Refunded</option>
</select>

<button type="submit" name="add_sale_btn" class="add-btn">+ Record Sale</button>
<p id="salesFormMsg" class="<?php echo $salesPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="grid-column: 1 / -1; <?php if ($salesPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo htmlspecialchars($salesPhpMsg); ?>
</p>
</form>

<!-- Search & Filter Form (queries MySQL) -->
<form class="table-controls sales-controls" method="GET" action="index.php">
<input type="hidden" name="page" value="sales" />
<input
type="text"
id="salesSearch"
name="search"
class="search-input"
placeholder="Search by Order ID, customer, or product..."
value="<?php echo htmlspecialchars($searchQuery); ?>"
/>

<select id="salesCategoryFilter" name="category" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($categoryFilter === "All") echo "selected"; ?>>All Categories</option>
<option value="Graphics Card" <?php if ($categoryFilter === "Graphics Card") echo "selected"; ?>>Graphics Card</option>
<option value="Processor" <?php if ($categoryFilter === "Processor") echo "selected"; ?>>Processor</option>
<option value="Memory" <?php if ($categoryFilter === "Memory") echo "selected"; ?>>Memory</option>
<option value="Storage" <?php if ($categoryFilter === "Storage") echo "selected"; ?>>Storage</option>
<option value="Accessories" <?php if ($categoryFilter === "Accessories") echo "selected"; ?>>Accessories</option>
</select>

<select id="salesStatusFilter" name="status" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($statusFilter === "All") echo "selected"; ?>>All Statuses</option>
<option value="Paid" <?php if ($statusFilter === "Paid") echo "selected"; ?>>Paid</option>
<option value="Pending" <?php if ($statusFilter === "Pending") echo "selected"; ?>>Pending</option>
<option value="Refunded" <?php if ($statusFilter === "Refunded") echo "selected"; ?>>Refunded</option>
</select>

<button type="submit" class="add-btn" style="padding: 9px 14px;">Search</button>
<button type="button" class="print-btn" onclick="window.print()">
Print Report
</button>
</form>

<!-- Live MySQL Sales Table -->
<table class="stock-table">
<thead>
<tr>
<th>Order ID</th>
<th>Date</th>
<th>Customer</th>
<th>Product</th>
<th>Category</th>
<th>Qty</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if (empty($sales)) { ?>
<tr>
<td colspan="9" style="text-align:center; color:#a99bc4;">No sales records found.</td>
</tr>
<?php } else { ?>
<?php foreach ($sales as $sale) {
    $statusClass = "status-inactive";
    if ($sale["status"] === "Paid") {
        $statusClass = "status-active";
    } elseif ($sale["status"] === "Pending") {
        $statusClass = "status-leave";
    }
?>
<tr>
<td><?php echo htmlspecialchars($sale["order_code"]); ?></td>
<td><?php echo htmlspecialchars($sale["sale_date"]); ?></td>
<td><?php echo htmlspecialchars($sale["customer"]); ?></td>
<td><?php echo htmlspecialchars($sale["product"]); ?></td>
<td><?php echo htmlspecialchars($sale["category"]); ?></td>
<td><?php echo intval($sale["qty"]); ?></td>
<td><?php echo htmlspecialchars($currency); ?> <?php echo number_format(floatval($sale["amount"]), 2); ?></td>
<td>
<form method="POST" action="index.php?page=sales" style="display:flex; gap:6px; align-items:center;">
<input type="hidden" name="order_code" value="<?php echo htmlspecialchars($sale["order_code"]); ?>" />
<select name="sale_status" class="inline-select <?php echo $statusClass; ?>">
<option value="Paid" <?php if ($sale["status"] === "Paid") echo "selected"; ?>>Paid</option>
<option value="Pending" <?php if ($sale["status"] === "Pending") echo "selected"; ?>>Pending</option>
<option value="Refunded" <?php if ($sale["status"] === "Refunded") echo "selected"; ?>>Refunded</option>
</select>
<button type="submit" name="update_sale_btn" class="qty-btn" title="Save Status" style="width:auto; padding:0 8px;">Save</button>
</form>
</td>
<td>
<form method="POST" action="index.php?page=sales" style="display:inline;" onsubmit="return confirm('Delete order <?php echo htmlspecialchars($sale["order_code"]); ?>?');">
<input type="hidden" name="order_code" value="<?php echo htmlspecialchars($sale["order_code"]); ?>" />
<button type="submit" name="delete_sale_btn" class="delete-btn">Delete</button>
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