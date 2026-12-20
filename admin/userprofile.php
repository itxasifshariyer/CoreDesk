<?php
require "../auth.php";
requireAdminLogin();

$profilePhpMsg = "";
$profilePhpSuccess = false;

$profAdminId = $_SESSION["userid"];
$profFullName = $_SESSION["username"];
$profRole = "System Administrator";
$profEmail = "asif.admin@coredesk.com";
$profPhone = "01711-000101";
$profBranch = "Management - Agargaon Branch";
$profJoined = "2025-01-15";
$profStatus = "Active";

function isValidProfile($fullName, $email, $phone, $branch) {
    $allowedBranches = array(
        "Management - Agargaon Branch",
        "Management - Multiplan Branch",
        "Head Office - Dhaka"
    );

    if ($fullName === "" || strlen($fullName) < 3) {
        return "Server Validation: Full Name must be at least 3 characters long.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Server Validation: Please enter a valid Email Address.";
    }
    if ($phone === "" || strlen($phone) < 7) {
        return "Server Validation: Please enter a valid Phone Number (at least 7 characters).";
    }
    if (!in_array($branch, $allowedBranches)) {
        return "Server Validation: Invalid branch selected.";
    }
    return "";
}

if (isset($_POST["save_profile_btn"])) {
    $profFullName = isset($_POST["prof_full_name"]) ? cleanInput($_POST["prof_full_name"]) : "";
    $profEmail = isset($_POST["prof_email"]) ? cleanInput($_POST["prof_email"]) : "";
    $profPhone = isset($_POST["prof_phone"]) ? cleanInput($_POST["prof_phone"]) : "";
    $profBranch = isset($_POST["prof_branch"]) ? cleanInput($_POST["prof_branch"]) : "Management - Agargaon Branch";

    $validationError = isValidProfile($profFullName, $profEmail, $profPhone, $profBranch);

    if ($validationError !== "") {
        $profilePhpMsg = $validationError;
        $profilePhpSuccess = false;
    } else {
        $_SESSION["username"] = $profFullName;
        $profilePhpMsg = "Admin profile updated successfully!";
        $profilePhpSuccess = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Profile - CoreDesk</title>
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
<span class="user-name" id="headerAdminName">
<?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo htmlspecialchars($_SESSION["userid"]); ?>)
</span>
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
<h2>Admin User Profile</h2>
<p class="welcome-text">
View and update your administrator account details.
</p>
</div>

<div class="content-panel">
<div class="profile-banner">
<div class="profile-big-avatar">👤</div>
<div class="profile-banner-info">
<h3 id="profileDisplayName"><?php echo htmlspecialchars($_SESSION["username"]); ?></h3>
<p>System Administrator • ID: <?php echo htmlspecialchars($_SESSION["userid"]); ?></p>
</div>
<span class="status-badge-active">Active</span>
</div>

<form
id="adminProfileForm"
class="settings-section"
method="POST"
action="userprofile.php"
onsubmit="return saveAdminProfile(event)"
novalidate
>
<h3 class="section-title">Personal & Account Information</h3>

<div class="settings-grid">
<div class="input-group">
<label for="profAdminId">Admin ID:</label>
<input
type="text"
id="profAdminId"
value="<?php echo htmlspecialchars($profAdminId); ?>"
readonly
class="readonly-input"
/>
</div>

<div class="input-group">
<label for="profFullName">Full Name:</label>
<input
type="text"
id="profFullName"
name="prof_full_name"
value="<?php echo htmlspecialchars($profFullName); ?>"
/>
</div>

<div class="input-group">
<label for="profRole">Role / Designation:</label>
<input
type="text"
id="profRole"
value="<?php echo htmlspecialchars($profRole); ?>"
readonly
class="readonly-input"
/>
</div>

<div class="input-group">
<label for="profEmail">Email Address:</label>
<input
type="email"
id="profEmail"
name="prof_email"
value="<?php echo htmlspecialchars($profEmail); ?>"
/>
</div>

<div class="input-group">
<label for="profPhone">Phone Number:</label>
<input
type="text"
id="profPhone"
name="prof_phone"
value="<?php echo htmlspecialchars($profPhone); ?>"
/>
</div>

<div class="input-group">
<label for="profBranch">Department / Branch:</label>
<select id="profBranch" name="prof_branch">
<option value="Management - Agargaon Branch" <?php if ($profBranch === "Management - Agargaon Branch") echo "selected"; ?>>
Management - Agargaon Branch
</option>
<option value="Management - Multiplan Branch" <?php if ($profBranch === "Management - Multiplan Branch") echo "selected"; ?>>
Management - Multiplan Branch
</option>
<option value="Head Office - Dhaka" <?php if ($profBranch === "Head Office - Dhaka") echo "selected"; ?>>
Head Office - Dhaka
</option>
</select>
</div>

<div class="input-group">
<label for="profJoined">Joined Date:</label>
<input
type="text"
id="profJoined"
value="<?php echo htmlspecialchars($profJoined); ?>"
readonly
class="readonly-input"
/>
</div>

<div class="input-group">
<label for="profStatus">Account Status:</label>
<input
type="text"
id="profStatus"
value="<?php echo htmlspecialchars($profStatus); ?>"
readonly
class="readonly-input"
/>
</div>
</div>

<div class="profile-btn-row">
<button type="submit" name="save_profile_btn" class="add-btn">Save Profile</button>
<a href="settings.php" class="print-btn">Change Password</a>
</div>
<p id="profileFormMsg" class="<?php echo $profilePhpSuccess ? 'form-success-msg' : 'form-error-msg'; ?>" style="<?php if ($profilePhpMsg !== '') echo 'display:block;'; ?>">
<?php echo htmlspecialchars($profilePhpMsg); ?>
</p>
</form>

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
</body>
</html>