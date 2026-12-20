<?php
require "../auth.php";
requireAdminLogin();

$custPhpMsg = "";
$custPhpSuccess = false;
$enteredCustName = "";
$enteredCustEmail = "";
$enteredCustPhone = "";
$selectedCustTier = "Regular";
$selectedCustStatus = "Active";
$addedCust = null;

function isValidCustomer($name, $email, $phone, $tier, $status) {
$allowedTiers = array("Regular", "VIP", "Corporate");
$allowedStatuses = array("Active", "Inactive", "Blocked");

if ($name === "" || strlen($name) < 3) {
return "Server Validation: Customer name must be at least 3 characters.";
}
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
return "Server Validation: Please provide a valid email address.";
}
if ($phone === "" || strlen($phone) < 7) {
return "Server Validation: Phone number must be at least 7 digits.";
}
if (!in_array($tier, $allowedTiers)) {
return "Server Validation: Invalid customer tier selected.";
}
if (!in_array($status, $allowedStatuses)) {
return "Server Validation: Invalid customer status selected.";
}
return "";
}

if (isset($_POST["add_cust_btn"])) {
$enteredCustName = isset($_POST["cust_name"]) ? cleanInput($_POST["cust_name"]) : "";
$enteredCustEmail = isset($_POST["cust_email"]) ? cleanInput($_POST["cust_email"]) : "";
$enteredCustPhone = isset($_POST["cust_phone"]) ? cleanInput($_POST["cust_phone"]) : "";
$selectedCustTier = isset($_POST["cust_tier"]) ? cleanInput($_POST["cust_tier"]) : "Regular";
$selectedCustStatus = isset($_POST["cust_status"]) ? cleanInput($_POST["cust_status"]) : "Active";

$validationError = isValidCustomer(
$enteredCustName,
$enteredCustEmail,
$enteredCustPhone,
$selectedCustTier,
$selectedCustStatus
);

if ($validationError !== "") {
$custPhpMsg = $validationError;
$custPhpSuccess = false;
} else {
$custPhpMsg = "Server Validation Passed: Customer '" . $enteredCustName . "' (" . $selectedCustTier . ") validated by PHP!";
$custPhpSuccess = true;

$addedCust = array(
"name" => $enteredCustName,
"email" => $enteredCustEmail,
"phone" => $enteredCustPhone,
"tier" => $selectedCustTier,
"status" => $selectedCustStatus
);

$enteredCustName = "";
$enteredCustEmail = "";
$enteredCustPhone = "";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Customers - CoreDesk</title>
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
<a href="managecustomers.php" class="nav-item active">Manage Customers</a>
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
<h2>Manage Customers</h2>
<p class="welcome-text">
View registered buyers, manage membership tiers, and update account statuses.
</p>
</div>

<div class="dashboard-cards">
<div class="stat-card card-purple">
<div class="stat-card-info">
<span class="stat-label">Total Customers</span>
<span class="stat-value" id="custTotalCount">0 Users</span>
</div>
</div>

<div class="stat-card card-green">
<div class="stat-card-info">
<span class="stat-label">Active Accounts</span>
<span class="stat-value" id="custActiveCount">0 Active</span>
</div>
</div>

<div class="stat-card card-amber">
<div class="stat-card-info">
<span class="stat-label">VIP Members</span>
<span class="stat-value" id="custVipCount">0 VIPs</span>
</div>
</div>
</div>

<div class="content-panel">
<form class="customer-form" method="POST" action="managecustomers.php" onsubmit="return validateCustomerDual(event)" novalidate>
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

<div class="table-controls sales-controls">
<input
type="text"
id="custSearch"
class="search-input"
placeholder="Search by ID, name, email, or phone..."
oninput="filterCustomers()"
/>

<select id="custTierFilter" class="inline-select" onchange="filterCustomers()">
<option value="All">All Tiers</option>
<option value="Regular">Regular</option>
<option value="VIP">VIP</option>
<option value="Corporate">Corporate</option>
</select>

<select id="custStatusFilter" class="inline-select" onchange="filterCustomers()">
<option value="All">All Statuses</option>
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
<option value="Blocked">Blocked</option>
</select>
</div>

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
<tbody id="customerTableBody"></tbody>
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
<?php if ($addedCust !== null) { ?>
<script>
window.addEventListener("load", function () {
    customerRecords.unshift({
        id: "CUST" + nextCustNumber,
        name: <?php echo json_encode($addedCust["name"]); ?>,
        email: <?php echo json_encode($addedCust["email"]); ?>,
        phone: <?php echo json_encode($addedCust["phone"]); ?>,
        tier: <?php echo json_encode($addedCust["tier"]); ?>,
        orders: 0,
        status: <?php echo json_encode($addedCust["status"]); ?>
    });
    nextCustNumber++;
    renderCustomers();
});
</script>
<?php } ?>
</body>
</html>