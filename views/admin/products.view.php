<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Product Reports - CoreDesk</title>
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
<a href="index.php?page=products" class="nav-item active">Product Reports</a>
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
<h2>Product Reports</h2>
<p class="welcome-text">
Monitor PC component inventory, stock levels, and add new products.
</p>
</div>

<!-- Live MySQL KPI Cards -->
<div class="dashboard-cards product-kpi-grid">
<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Stock Units</span>
<span class="stat-value" id="prodTotalUnits"><?php echo $totalUnits; ?> Units</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Total Products</span>
<span class="stat-value" id="prodTotalCount"><?php echo $itemCount; ?> Items</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">Low / Out of Stock</span>
<span class="stat-value" id="prodLowStock"><?php echo $lowStockAlerts; ?> Alerts</span>
</div>
</div>

<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Inventory Value</span>
<span class="stat-value" id="prodTotalValue"><?php echo htmlspecialchars($currency); ?> <?php echo number_format($totalValue, 2); ?></span>
</div>
</div>
</div>

<div class="content-panel">
<!-- Add Product Form -->
<form class="product-form" method="POST" action="index.php?page=products" onsubmit="return validateProductDual(event)" novalidate>
<input
type="text"
id="prodName"
name="prod_name"
placeholder="Product Name (e.g. RTX 4070)"
value="<?php echo htmlspecialchars($enteredProdName); ?>"
/>
<input
type="text"
id="prodBrand"
name="prod_brand"
placeholder="Brand (e.g. ASUS, MSI)"
value="<?php echo htmlspecialchars($enteredProdBrand); ?>"
/>

<select id="prodCategory" name="prod_category">
<option value="Graphics Card" <?php if ($selectedProdCategory === "Graphics Card") echo "selected"; ?>>Graphics Card (GPU)</option>
<option value="Processor" <?php if ($selectedProdCategory === "Processor") echo "selected"; ?>>Processor (CPU)</option>
<option value="RAM" <?php if ($selectedProdCategory === "RAM") echo "selected"; ?>>RAM (Memory)</option>
<option value="SSD / Storage" <?php if ($selectedProdCategory === "SSD / Storage") echo "selected"; ?>>SSD / Storage</option>
<option value="Motherboard" <?php if ($selectedProdCategory === "Motherboard") echo "selected"; ?>>Motherboard</option>
<option value="Power Supply" <?php if ($selectedProdCategory === "Power Supply") echo "selected"; ?>>Power Supply (PSU)</option>
<option value="Cooling" <?php if ($selectedProdCategory === "Cooling") echo "selected"; ?>>Cooling</option>
<option value="PC Case" <?php if ($selectedProdCategory === "PC Case") echo "selected"; ?>>PC Case</option>
<option value="Monitor" <?php if ($selectedProdCategory === "Monitor") echo "selected"; ?>>Monitor</option>
<option value="Peripherals" <?php if ($selectedProdCategory === "Peripherals") echo "selected"; ?>>Peripherals</option>
</select>

<input
type="number"
id="prodPrice"
name="prod_price"
placeholder="Price (Tk)"
min="1"
step="0.01"
value="<?php echo htmlspecialchars($enteredProdPrice); ?>"
/>
<input
type="number"
id="prodStock"
name="prod_stock"
placeholder="Stock Qty"
min="0"
value="<?php echo htmlspecialchars($enteredProdStock); ?>"
/>

<button type="submit" name="add_prod_btn" class="add-btn">+ Add Product</button>
<p id="prodFormMsg" class="<?php echo $prodPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="grid-column: 1 / -1; <?php if ($prodPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo htmlspecialchars($prodPhpMsg); ?>
</p>
</form>

<!-- Search & Filter Form (queries MySQL) -->
<form class="table-controls sales-controls" method="GET" action="index.php">
<input type="hidden" name="page" value="products" />
<input
type="text"
id="prodSearch"
name="search"
class="search-input"
placeholder="Search by ID, product name, or brand..."
value="<?php echo htmlspecialchars($searchQuery); ?>"
/>

<select id="prodCategoryFilter" name="category" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($categoryFilter === "All") echo "selected"; ?>>All Categories</option>
<option value="Graphics Card" <?php if ($categoryFilter === "Graphics Card") echo "selected"; ?>>Graphics Card (GPU)</option>
<option value="Processor" <?php if ($categoryFilter === "Processor") echo "selected"; ?>>Processor (CPU)</option>
<option value="RAM" <?php if ($categoryFilter === "RAM") echo "selected"; ?>>RAM (Memory)</option>
<option value="SSD / Storage" <?php if ($categoryFilter === "SSD / Storage") echo "selected"; ?>>SSD / Storage</option>
<option value="Motherboard" <?php if ($categoryFilter === "Motherboard") echo "selected"; ?>>Motherboard</option>
<option value="Power Supply" <?php if ($categoryFilter === "Power Supply") echo "selected"; ?>>Power Supply (PSU)</option>
<option value="Cooling" <?php if ($categoryFilter === "Cooling") echo "selected"; ?>>Cooling</option>
<option value="PC Case" <?php if ($categoryFilter === "PC Case") echo "selected"; ?>>PC Case</option>
<option value="Monitor" <?php if ($categoryFilter === "Monitor") echo "selected"; ?>>Monitor</option>
<option value="Peripherals" <?php if ($categoryFilter === "Peripherals") echo "selected"; ?>>Peripherals</option>
</select>

<select id="prodStockFilter" name="stock_status" class="inline-select" onchange="this.form.submit()">
<option value="All" <?php if ($stockFilter === "All") echo "selected"; ?>>All Stock Status</option>
<option value="In Stock" <?php if ($stockFilter === "In Stock") echo "selected"; ?>>In Stock</option>
<option value="Low Stock" <?php if ($stockFilter === "Low Stock") echo "selected"; ?>>Low Stock (≤ <?php echo intval($lowStockLimit); ?>)</option>
<option value="Out of Stock" <?php if ($stockFilter === "Out of Stock") echo "selected"; ?>>Out of Stock</option>
</select>

<button type="submit" class="add-btn" style="padding: 9px 14px;">Search</button>
<button type="button" class="print-btn" onclick="window.print()">
Print Report
</button>
</form>

<!-- Live MySQL Product Table -->
<table class="stock-table">
<thead>
<tr>
<th>ID</th>
<th>Product Name</th>
<th>Brand</th>
<th>Category</th>
<th>Unit Price</th>
<th>Stock</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if (empty($products)) { ?>
<tr>
<td colspan="8" style="text-align:center; color:#a99bc4;">No products found.</td>
</tr>
<?php } else { ?>
<?php foreach ($products as $prod) {
    $stockQty = intval($prod["stock"]);
    if ($stockQty <= 0) {
        $statusText = "Out of Stock";
        $statusClass = "status-inactive";
    } elseif ($stockQty <= $lowStockLimit) {
        $statusText = "Low Stock";
        $statusClass = "status-leave";
    } else {
        $statusText = "In Stock";
        $statusClass = "status-active";
    }
?>
<tr>
<td><?php echo htmlspecialchars($prod["prod_code"]); ?></td>
<td><?php echo htmlspecialchars($prod["name"]); ?></td>
<td><?php echo htmlspecialchars($prod["brand"]); ?></td>
<td><?php echo htmlspecialchars($prod["category"]); ?></td>
<td><?php echo htmlspecialchars($currency); ?> <?php echo number_format(floatval($prod["price"]), 2); ?></td>
<td>
<div class="stock-control">
<form method="POST" action="index.php?page=products" style="display:inline;">
<input type="hidden" name="prod_code" value="<?php echo htmlspecialchars($prod["prod_code"]); ?>" />
<input type="hidden" name="stock_change" value="-1" />
<button type="submit" name="adjust_stock_btn" class="qty-btn">-</button>
</form>
<span><?php echo $stockQty; ?></span>
<form method="POST" action="index.php?page=products" style="display:inline;">
<input type="hidden" name="prod_code" value="<?php echo htmlspecialchars($prod["prod_code"]); ?>" />
<input type="hidden" name="stock_change" value="1" />
<button type="submit" name="adjust_stock_btn" class="qty-btn">+</button>
</form>
</div>
</td>
<td class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
<td>
<form method="POST" action="index.php?page=products" style="display:inline;" onsubmit="return confirm('Delete product <?php echo htmlspecialchars($prod["prod_code"]); ?>?');">
<input type="hidden" name="prod_code" value="<?php echo htmlspecialchars($prod["prod_code"]); ?>" />
<button type="submit" name="delete_prod_btn" class="delete-btn">Delete</button>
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