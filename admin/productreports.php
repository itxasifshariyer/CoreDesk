<?php
require "../auth.php";
requireAdminLogin();

$prodPhpMsg = "";
$prodPhpSuccess = false;
$enteredProdName = "";
$enteredProdBrand = "";
$selectedProdCategory = "Graphics Card";
$enteredProdPrice = "";
$enteredProdStock = "";
$addedProd = null;

function isValidProduct($name, $brand, $category, $priceRaw, $stockRaw) {
$allowedCategories = array(
"Graphics Card",
"Processor",
"RAM",
"SSD / Storage",
"Motherboard",
"Power Supply",
"Cooling",
"PC Case",
"Monitor",
"Peripherals"
);

if ($name === "" || strlen($name) < 2) {
return "Server Validation: Product name must be at least 2 characters.";
}
if ($brand === "" || strlen($brand) < 2) {
return "Server Validation: Brand name must be at least 2 characters.";
}
if (!in_array($category, $allowedCategories)) {
return "Server Validation: Invalid product category selected.";
}
if ($priceRaw === "" || !is_numeric($priceRaw) || floatval($priceRaw) < 1) {
return "Server Validation: Unit price must be at least 1.";
}
if ($stockRaw === "" || !is_numeric($stockRaw) || intval($stockRaw) < 0) {
return "Server Validation: Stock quantity must be 0 or more.";
}
return "";
}

if (isset($_POST["add_prod_btn"])) {
$enteredProdName = isset($_POST["prod_name"]) ? cleanInput($_POST["prod_name"]) : "";
$enteredProdBrand = isset($_POST["prod_brand"]) ? cleanInput($_POST["prod_brand"]) : "";
$selectedProdCategory = isset($_POST["prod_category"]) ? cleanInput($_POST["prod_category"]) : "Graphics Card";
$enteredProdPrice = isset($_POST["prod_price"]) ? cleanInput($_POST["prod_price"]) : "";
$enteredProdStock = isset($_POST["prod_stock"]) ? cleanInput($_POST["prod_stock"]) : "";

$validationError = isValidProduct(
$enteredProdName,
$enteredProdBrand,
$selectedProdCategory,
$enteredProdPrice,
$enteredProdStock
);

if ($validationError !== "") {
$prodPhpMsg = $validationError;
$prodPhpSuccess = false;
} else {
$prodPhpMsg = "Product '" . $enteredProdName . "' (" . $enteredProdBrand . ") validated and added successfully!";
$prodPhpSuccess = true;

$addedProd = array(
"name" => $enteredProdName,
"brand" => $enteredProdBrand,
"category" => $selectedProdCategory,
"price" => floatval($enteredProdPrice),
"stock" => intval($enteredProdStock)
);

$enteredProdName = "";
$enteredProdBrand = "";
$enteredProdPrice = "";
$enteredProdStock = "";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Product Reports - CoreDesk</title>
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
<a href="productreports.php" class="nav-item active">Product Reports</a>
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
<h2>Product Reports</h2>
<p class="welcome-text">
Monitor PC component inventory, stock levels, and add new products.
</p>
</div>

<div class="dashboard-cards product-kpi-grid">
<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Stock Units</span>
<span class="stat-value" id="prodTotalUnits">0 Units</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Total Products</span>
<span class="stat-value" id="prodTotalCount">0 Items</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">Low / Out of Stock</span>
<span class="stat-value" id="prodLowStock">0 Alerts</span>
</div>
</div>

<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Inventory Value</span>
<span class="stat-value" id="prodTotalValue">Tk 0.00</span>
</div>
</div>
</div>

<div class="content-panel">
<form class="product-form" method="POST" action="productreports.php" onsubmit="return validateProductDual(event)" novalidate>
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

<div class="table-controls sales-controls">
<input
type="text"
id="prodSearch"
class="search-input"
placeholder="Search by ID, product name, or brand..."
oninput="filterProducts()"
/>

<select id="prodCategoryFilter" class="inline-select" onchange="filterProducts()">
<option value="All">All Categories</option>
<option value="Graphics Card">Graphics Card (GPU)</option>
<option value="Processor">Processor (CPU)</option>
<option value="RAM">RAM (Memory)</option>
<option value="SSD / Storage">SSD / Storage</option>
<option value="Motherboard">Motherboard</option>
<option value="Power Supply">Power Supply (PSU)</option>
<option value="Cooling">Cooling</option>
<option value="PC Case">PC Case</option>
<option value="Monitor">Monitor</option>
<option value="Peripherals">Peripherals</option>
</select>

<select id="prodStockFilter" class="inline-select" onchange="filterProducts()">
<option value="All">All Stock Status</option>
<option value="In Stock">In Stock</option>
<option value="Low Stock">Low Stock (≤ 5)</option>
<option value="Out of Stock">Out of Stock</option>
</select>

<button type="button" class="print-btn" onclick="window.print()">
Print Report
</button>
</div>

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
<tbody id="productTableBody"></tbody>
</table>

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
<?php if ($addedProd !== null) { ?>
<script>
window.addEventListener("load", function () {
    productRecords.unshift({
        id: "PRD" + nextProdNumber,
        name: <?php echo json_encode($addedProd["name"]); ?>,
        brand: <?php echo json_encode($addedProd["brand"]); ?>,
        category: <?php echo json_encode($addedProd["category"]); ?>,
        price: <?php echo json_encode($addedProd["price"]); ?>,
        stock: <?php echo json_encode($addedProd["stock"]); ?>
    });
    nextProdNumber++;
    renderProducts();
});
</script>
<?php } ?>
</body>
</html>