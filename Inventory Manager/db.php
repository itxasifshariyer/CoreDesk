<?php
session_start();

// db connection
$conn = mysqli_connect("localhost", "root", "", "coredesk");

if (!$conn) {
    die("Database connection failed.");
}

function show($text) {
    return htmlspecialchars((string)$text);
}

function pageLink($page, $id = "") {
    if ($id != "") {
        return "index.php?page=" . $page . "&id=" . $id;
    }
    return "index.php?page=" . $page;
}

function goToPage($page) {
    header("Location: index.php?page=" . $page);
    exit;
}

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

// role validation for inventory manager pages
function isInventoryManagerLoggedIn($conn) {
    $user = getLoggedInUser($conn);
    if ($user == null) {
        return false;
    }

    $dbRole = isset($user["role"]) ? strtolower(trim($user["role"])) : "";
    if ($dbRole != "inventory manager" && $dbRole != "inventory") {
        return false;
    }

    if (isset($_SESSION["role"])) {
        $sessRole = strtolower(trim($_SESSION["role"]));
        if ($sessRole != "inventory" && $sessRole != "inventory manager") {
            return false;
        }
    }

    if (isset($_SESSION["user_role"])) {
        $userRole = strtolower(trim($_SESSION["user_role"]));
        if ($userRole != "inventory manager" && $userRole != "inventory") {
            return false;
        }
    }

    return true;
}

function checkLogin($conn) {
    if (getLoggedInUser($conn) == null) {
        header("Location: ../index.php");
        exit;
    }

    if (!isInventoryManagerLoggedIn($conn)) {
        setMessage("Access denied! Only Inventory Manager can open this page.", "error");
        header("Location: ../index.php");
        exit;
    }
}

function getStockStatus($qty, $limit) {
    if ($qty == 0) {
        return "Out of Stock";
    }
    if ($qty <= $limit) {
        return "Low Stock";
    }
    return "In Stock";
}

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

// footer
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
