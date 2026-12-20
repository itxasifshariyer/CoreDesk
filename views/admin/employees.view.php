<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Employees - CoreDesk</title>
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
<a href="index.php?page=employees" class="nav-item active">Manage Employees</a>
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
<h2>Manage Employees</h2>
<p class="welcome-text">
Add, remove, or update staff positions and active statuses.
</p>
</div>

<div class="content-panel">
<!-- Add Employee Form -->
<form class="emp-form" method="POST" action="index.php?page=employees" onsubmit="return validateEmployeeDual(event)" novalidate>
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

<!-- Search Form (queries MySQL) -->
<form class="table-controls" method="GET" action="index.php">
<input type="hidden" name="page" value="employees" />
<input
type="text"
id="empSearch"
name="search"
class="search-input"
placeholder="Search by ID, name, or position..."
value="<?php echo htmlspecialchars($searchQuery); ?>"
/>
<button type="submit" class="add-btn" style="padding: 9px 14px;">Search</button>
<span id="empCount" class="emp-count">Total: <?php echo count($employees); ?> Employee(s)</span>
</form>

<!-- Live MySQL Employee Table -->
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
<tbody>
<?php if (empty($employees)) { ?>
<tr>
<td colspan="5" style="text-align:center; color:#a99bc4;">No employees found.</td>
</tr>
<?php } else { ?>
<?php foreach ($employees as $emp) {
    $statusClass = "status-inactive";
    if ($emp["status"] === "Active") {
        $statusClass = "status-active";
    } elseif ($emp["status"] === "On Leave") {
        $statusClass = "status-leave";
    }
    $formId = "update_form_" . $emp["emp_code"];
?>
<tr>
<td><?php echo htmlspecialchars($emp["emp_code"]); ?></td>
<td><?php echo htmlspecialchars($emp["full_name"]); ?></td>
<td>
<select form="<?php echo $formId; ?>" name="emp_position" class="inline-select">
<?php
$positions = array("Senior Technician", "Junior Technician", "Sales Manager", "Salesperson", "Inventory Specialist");
foreach ($positions as $pos) {
    $sel = ($emp["position"] === $pos) ? "selected" : "";
    echo '<option value="' . htmlspecialchars($pos) . '" ' . $sel . '>' . htmlspecialchars($pos) . '</option>';
}
?>
</select>
</td>
<td>
<select form="<?php echo $formId; ?>" name="emp_status" class="inline-select <?php echo $statusClass; ?>">
<?php
$statuses = array("Active", "On Leave", "Inactive");
foreach ($statuses as $st) {
    $sel = ($emp["status"] === $st) ? "selected" : "";
    echo '<option value="' . htmlspecialchars($st) . '" ' . $sel . '>' . htmlspecialchars($st) . '</option>';
}
?>
</select>
</td>
<td style="display:flex; gap:6px; align-items:center;">
<form id="<?php echo $formId; ?>" method="POST" action="index.php?page=employees" style="display:inline;">
<input type="hidden" name="emp_code" value="<?php echo htmlspecialchars($emp["emp_code"]); ?>" />
<button type="submit" name="update_emp_btn" class="add-btn" style="padding: 5px 10px; font-size: 12px;">Save</button>
</form>
<form method="POST" action="index.php?page=employees" style="display:inline;" onsubmit="return confirm('Delete employee <?php echo htmlspecialchars($emp["emp_code"]); ?>?');">
<input type="hidden" name="emp_code" value="<?php echo htmlspecialchars($emp["emp_code"]); ?>" />
<button type="submit" name="delete_emp_btn" class="delete-btn">Delete</button>
</form>
</td>
</tr>
<?php } ?>
<?php } ?>
</tbody>
</table>

<div class="action-footer">
<a href="index.php?page=dashboard" class="back-btn">← Back to Dashboard</a>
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