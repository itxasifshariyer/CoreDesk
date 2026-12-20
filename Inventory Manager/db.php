<?php
session_start();

// Database connection (XAMPP localhost)
$conn = mysqli_connect("localhost", "root", "", "coredesk");

if (!$conn) {
    die("Database connection failed.");
}

// Show text safely in HTML
function show($text) {
    return htmlspecialchars((string)$text);
}

// Make page link
function pageLink($page, $id = "") {
    if ($id != "") {
        return "index.php?page=" . $page . "&id=" . $id;
    }
    return "index.php?page=" . $page;
}

// Go to another page
function goToPage($page) {
    header("Location: index.php?page=" . $page);
    exit;
}

// Flash message stored in session
function setMessage($text, $type = "success") {
    $_SESSION["message"] = $text;
    $_SESSION["message_type"] = $type;
}

function showMessage() {
    if (isset($_SESSION["message"])) {
        $type = "message";
        if (isset($_SESSION["message_type"]) && $_SESSION["message_type"] == "error") {
            $type = "error";
        }
        echo '<p class="' . $type . '">' . show($_SESSION["message"]) . '</p>';
        unset($_SESSION["message"]);
        unset($_SESSION["message_type"]);
    }
}

// Get current logged in user from database
function getLoggedInUser($conn) {
    if (!isset($_SESSION["user_id"])) {
        return null;
    }

    $id = mysqli_real_escape_string($conn, $_SESSION["user_id"]);
    $sql = "SELECT * FROM users WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        return $user;
    }
    return null;
}

// Send user to login page if not logged in
function checkLogin($conn) {
    if (getLoggedInUser($conn) == null) {
        goToPage("login");
    }
}

// Stock status text
function getStockStatus($qty, $limit) {
    if ($qty == 0) {
        return "Out of Stock";
    }
    if ($qty <= $limit) {
        return "Low Stock";
    }
    return "In Stock";
}

// Top header and sidebar menu
function showHeader($conn, $activePage, $pageTitle) {
    $user = getLoggedInUser($conn);
    $userName = $user ? $user["name"] : "Inventory Manager";
    $userId = $user ? $user["id"] : "INV101";
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo show($pageTitle); ?> - CoreDesk</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
<header class="top-header">
    <div class="brand">
        <div class="brand-logo">💻</div>
        <div class="brand-name">
            <strong>CoreDesk</strong>
            <span>Computer Shop</span>
        </div>
        <p class="header-panel-name">Inventory Manager Panel</p>
    </div>
    <div class="header-user">
        <div class="user-details">
            <strong>Inventory Manager</strong>
            <small><?php echo show($userName); ?> (<?php echo show($userId); ?>)</small>
        </div>
        <a href="<?php echo pageLink('profile'); ?>" class="user-avatar" title="View Profile">
            <img src="pics/user-face.png" alt="Profile">
        </a>
        <a href="<?php echo pageLink('profile'); ?>" class="profile-arrow" title="View Profile">▾</a>
    </div>
</header>
<div class="page-layout">
    <aside class="sidebar">
        <a class="side-link <?php echo $activePage == "dashboard" ? "active" : ""; ?>" href="<?php echo pageLink('dashboard'); ?>">Dashboard</a>
        <a class="side-link <?php echo $activePage == "addproduct" ? "active" : ""; ?>" href="<?php echo pageLink('addproduct'); ?>">Add Product</a>
        <a class="side-link <?php echo $activePage == "manageproducts" ? "active" : ""; ?>" href="<?php echo pageLink('manageproducts'); ?>">Manage Products</a>
        <a class="side-link <?php echo $activePage == "stock" ? "active" : ""; ?>" href="<?php echo pageLink('stock'); ?>">Stock</a>
        <a class="side-link <?php echo $activePage == "suppliers" ? "active" : ""; ?>" href="<?php echo pageLink('suppliers'); ?>">Suppliers</a>
        <a class="side-link <?php echo $activePage == "lowstock" ? "active" : ""; ?>" href="<?php echo pageLink('lowstock'); ?>">Low Stock</a>
        <a class="side-link <?php echo $activePage == "settings" ? "active" : ""; ?>" href="<?php echo pageLink('settings'); ?>">Settings</a>
        <div class="sidebar-bottom">
            <a class="logout-link" href="<?php echo pageLink('logout'); ?>">⇥ &nbsp; Log Out</a>
        </div>
    </aside>
    <main class="main">
        <?php showMessage(); ?>
    <?php
}

// Bottom footer (only for Inventory Manager pages)
function showFooter() {
    ?>
    </main>
</div>
<footer class="site-footer">
    <span>&copy; 2026 CoreDesk Computer Shop. All Rights Reserved.</span>
    <span>Inventory Manager Panel &mdash; <strong>Md. Shah Anik Ahmed Rudra</strong></span>
</footer>
<script src="Assets/main.js"></script>
</body>
</html>
    <?php
}
?>
