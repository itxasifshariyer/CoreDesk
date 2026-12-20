<?php
require "../auth.php";
requireAdminLogin();

$empPhpMsg = "";
$empPhpSuccess = false;
$enteredEmpName = "";
$selectedEmpPos = "Senior Technician";
$selectedEmpStatus = "Active";
$addedEmp = null;

function isValidEmployee($name, $position, $status) {
$allowedPositions = array(
"Senior Technician",
"Junior Technician",
"Sales Manager",
"Salesperson",
"Inventory Specialist"
);
$allowedStatuses = array("Active", "On Leave", "Inactive");

if ($name === "" || strlen($name) < 3) {
return "Server Validation: Employee name must be at least 3 characters long.";
}
if (!in_array($position, $allowedPositions)) {
return "Server Validation: Invalid employee position selected.";
}
if (!in_array($status, $allowedStatuses)) {
return "Server Validation: Invalid employee status selected.";
}
return "";
}

if (isset($_POST["add_emp_btn"])) {
$enteredEmpName = isset($_POST["emp_name"]) ? cleanInput($_POST["emp_name"]) : "";
$selectedEmpPos = isset($_POST["emp_position"]) ? cleanInput($_POST["emp_position"]) : "Senior Technician";
$selectedEmpStatus = isset($_POST["emp_status"]) ? cleanInput($_POST["emp_status"]) : "Active";

$validationError = isValidEmployee($enteredEmpName, $selectedEmpPos, $selectedEmpStatus);

if ($validationError !== "") {
$empPhpMsg = $validationError;
$empPhpSuccess = false;
} else {
$empPhpMsg = "Server Validation Passed: Employee '" . $enteredEmpName . "' (" . $selectedEmpPos . ") validated by PHP!";
$empPhpSuccess = true;

$addedEmp = array(
"name" => $enteredEmpName,
"position" => $selectedEmpPos,
"status" => $selectedEmpStatus
);

$enteredEmpName = "";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Employees - CoreDesk</title>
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
<a href="admin.manageemployees.php" class="nav-item active">Manage Employees</a>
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
<h2>Manage Employees</h2>
<p class="welcome-text">
Add, remove, or update staff positions and active statuses.
</p>
</div>

<div class="content-panel">
<form class="emp-form" method="POST" action="admin.manageemployees.php" onsubmit="return validateEmployeeDual(event)" novalidate>
<input
type="text"
id="empName"
name="emp_name"
placeholder="Employee Full Name"
value="<?php echo htmlspecialchars($enteredEmpName); ?>"
/>

<select id="empPosition" name="emp_position">
<option value="Senior Technician" <?php if ($selectedEmpPos === "Senior Technician") echo "selected"; ?>>Senior Technician</option>
<option value="Junior Technician" <?php if ($selectedEmpPos === "Junior Technician") echo "selected"; ?>>Junior Technician</option>
<option value="Sales Manager" <?php if ($selectedEmpPos === "Sales Manager") echo "selected"; ?>>Sales Manager</option>
<option value="Salesperson" <?php if ($selectedEmpPos === "Salesperson") echo "selected"; ?>>Salesperson</option>
<option value="Inventory Specialist" <?php if ($selectedEmpPos === "Inventory Specialist") echo "selected"; ?>>Inventory Specialist</option>
</select>

<select id="empStatus" name="emp_status">
<option value="Active" <?php if ($selectedEmpStatus === "Active") echo "selected"; ?>>Active</option>
<option value="On Leave" <?php if ($selectedEmpStatus === "On Leave") echo "selected"; ?>>On Leave</option>
<option value="Inactive" <?php if ($selectedEmpStatus === "Inactive") echo "selected"; ?>>Inactive</option>
</select>

<button type="submit" name="add_emp_btn" class="add-btn">+ Add Employee</button>

<p id="empFormMsg" class="<?php echo $empPhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="grid-column: 1 / -1; <?php if ($empPhpMsg !== '') echo 'display:block;'; ?>">
<?php echo htmlspecialchars($empPhpMsg); ?>
</p>
</form>

<div class="table-controls">
<input
type="text"
id="empSearch"
class="search-input"
placeholder="Search by ID, name, or position..."
oninput="filterEmployees()"
/>
<span id="empCount" class="emp-count">Total: 0</span>
</div>

<table class="stock-table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Position</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody id="employeeTableBody"></tbody>
</table>

<div class="action-footer">
<a href="admin.dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</div>
</div>
</div>

<div class="app-footer">
<span>© 2026 CoreDesk Computer Shop. All Rights Reserved.</span>
<span>Admin Dashboard Panel</span>
</div>

<script src="../login.js"></script>
<?php if ($addedEmp !== null) { ?>
<script>
window.addEventListener("load", function () {
    employees.push({
        id: "EMP" + nextEmpNumber,
        name: <?php echo json_encode($addedEmp["name"]); ?>,
        position: <?php echo json_encode($addedEmp["position"]); ?>,
        status: <?php echo json_encode($addedEmp["status"]); ?>
    });
    nextEmpNumber++;
    filterEmployees();
});
</script>
<?php } ?>
</body>
</html>