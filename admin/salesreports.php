<?php
require "../auth.php";
requireAdminLogin();

$salesPhpMsg = "";
$salesPhpSuccess = false;
$enteredSaleCustomer = "";
$enteredSaleProduct = "";
$selectedSaleCategory = "Graphics Card";
$enteredSaleQty = "1";
$enteredSaleAmount = "";
$selectedSaleStatus = "Paid";
$addedSale = null;

function isValidSale($customer, $product, $category, $qtyRaw, $amountRaw, $status) {
$allowedCategories = array("Graphics Card", "Processor", "Memory", "Storage", "Accessories");
$allowedStatuses = array("Paid", "Pending", "Refunded");

if ($customer === "" || strlen($customer) < 2) {
return "Server Validation: Customer name must be at least 2 characters.";
}
if ($product === "" || strlen($product) < 2) {
return "Server Validation: Product name must be at least 2 characters.";
}
if (!in_array($category, $allowedCategories)) {
return "Server Validation: Invalid product category selected.";
}
if ($qtyRaw === "" || !is_numeric($qtyRaw) || intval($qtyRaw) < 1) {
return "Server Validation: Quantity must be at least 1.";
}
if ($amountRaw === "" || !is_numeric($amountRaw) || floatval($amountRaw) <= 0) {
return "Server Validation: Total amount must be greater than 0.";
}
if (!in_array($status, $allowedStatuses)) {
return "Server Validation: Invalid payment status selected.";
}
return "";
}

if (isset($_POST["add_sale_btn"])) {
$enteredSaleCustomer = isset($_POST["sale_customer"]) ? cleanInput($_POST["sale_customer"]) : "";
$enteredSaleProduct = isset($_POST["sale_product"]) ? cleanInput($_POST["sale_product"]) : "";
$selectedSaleCategory = isset($_POST["sale_category"]) ? cleanInput($_POST["sale_category"]) : "Graphics Card";
$enteredSaleQty = isset($_POST["sale_qty"]) ? cleanInput($_POST["sale_qty"]) : "1";
$enteredSaleAmount = isset($_POST["sale_amount"]) ? cleanInput($_POST["sale_amount"]) : "";
$selectedSaleStatus = isset($_POST["sale_status"]) ? cleanInput($_POST["sale_status"]) : "Paid";

$validationError = isValidSale(
$enteredSaleCustomer,
$enteredSaleProduct,
$selectedSaleCategory,
$enteredSaleQty,
$enteredSaleAmount,
$selectedSaleStatus
);

if ($validationError !== "") {
$salesPhpMsg = $validationError;
$salesPhpSuccess = false;
} else {
$salesPhpMsg = "Sale of '" . $enteredSaleProduct . "' to " . $enteredSaleCustomer . " recorded successfully!";
$salesPhpSuccess = true;

$addedSale = array(
"date" => date("Y-m-d"),
"customer" => $enteredSaleCustomer,
"product" => $enteredSaleProduct,
"category" => $selectedSaleCategory,
"qty" => intval($enteredSaleQty),
"amount" => floatval($enteredSaleAmount),
"status" => $selectedSaleStatus
);

$enteredSaleCustomer = "";
$enteredSaleProduct = "";
$enteredSaleQty = "1";
$enteredSaleAmount = "";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Sales Reports - CoreDesk</title>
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
<a href="salesreports.php" class="nav-item active">Sales Reports</a>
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
<h2>Sales Reports</h2>
<p class="welcome-text">
Track shop revenue, filter transactions, and record new sales.
</p>
</div>

<div class="dashboard-cards">
<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Total Revenue</span>
<span class="stat-value" id="totalRevenue">Tk 0.00</span>
</div>
</div>

<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Transactions</span>
<span class="stat-value" id="totalTransactions">0 Orders</span>
</div>
</div>

<div class="stat-card card-blue">
<div class="stat-card-info">
<span class="stat-label">Units Sold</span>
<span class="stat-value" id="totalUnitsSold">0 Units</span>
</div>
</div>
</div>

<div class="content-panel">
<form class="sales-form" method="POST" action="salesreports.php" onsubmit="return validateSaleDual(event)" novalidate>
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

<div class="table-controls sales-controls">
<input
type="text"
id="salesSearch"
class="search-input"
placeholder="Search by Order ID, customer, or product..."
oninput="filterSales()"
/>

<select id="salesCategoryFilter" class="inline-select" onchange="filterSales()">
<option value="All">All Categories</option>
<option value="Graphics Card">Graphics Card</option>
<option value="Processor">Processor</option>
<option value="Memory">Memory</option>
<option value="Storage">Storage</option>
<option value="Accessories">Accessories</option>
</select>

<select id="salesStatusFilter" class="inline-select" onchange="filterSales()">
<option value="All">All Statuses</option>
<option value="Paid">Paid</option>
<option value="Pending">Pending</option>
<option value="Refunded">Refunded</option>
</select>

<button type="button" class="print-btn" onclick="window.print()">
Print Report
</button>
</div>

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
<tbody id="salesTableBody"></tbody>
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
<?php if ($addedSale !== null) { ?>
<script>
window.addEventListener("load", function () {
    salesRecords.unshift({
        id: "ORD" + nextOrderNumber,
        date: <?php echo json_encode($addedSale["date"]); ?>,
        customer: <?php echo json_encode($addedSale["customer"]); ?>,
        product: <?php echo json_encode($addedSale["product"]); ?>,
        category: <?php echo json_encode($addedSale["category"]); ?>,
        qty: <?php echo json_encode($addedSale["qty"]); ?>,
        amount: <?php echo json_encode($addedSale["amount"]); ?>,
        status: <?php echo json_encode($addedSale["status"]); ?>
    });
    nextOrderNumber++;
    renderSales();
});
</script>
<?php } ?>
</body>
</html>