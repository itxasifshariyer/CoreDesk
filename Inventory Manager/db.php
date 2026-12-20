<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define("BASE_PATH", __DIR__);
define("DB_HOST", "localhost");
define("DB_NAME", "coredesk");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_CHARSET", "utf8mb4");

function db() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed. Make sure MySQL is running in XAMPP and database '" . DB_NAME . "' exists. Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
        }
    }

    return $pdo;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function url($page, $params = []) {
    $query = array_merge(["page" => $page], $params);
    return "index.php?" . http_build_query($query);
}

function redirect_to($page, $params = []) {
    header("Location: " . url($page, $params));
    exit;
}

function set_app_cookie($name, $value, $days = 7) {
    setcookie($name, $value, [
        "expires" => time() + ($days * 86400),
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

function clear_app_cookie($name) {
    setcookie($name, "", [
        "expires" => time() - 3600,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

function set_message($message, $type = "success") {
    $_SESSION["message"] = $message;
    $_SESSION["message_type"] = $type;
}

function show_message() {
    if (!empty($_SESSION["message"])) {
        $message = e($_SESSION["message"]);
        $type = !empty($_SESSION["message_type"]) ? $_SESSION["message_type"] : "success";
        echo '<p class="' . e($type === "error" ? "error" : "message") . '">' . $message . '</p>';
        unset($_SESSION["message"], $_SESSION["message_type"]);
    }
}

function get_current_user_data() {
    if (empty($_SESSION["user_id"])) {
        return null;
    }

    $stmt = db()->prepare("SELECT id, name, email, role, password FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([":id" => $_SESSION["user_id"]]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_login() {
    if (!get_current_user_data()) {
        redirect_to("login");
    }
}

function product_status($quantity, $limit) {
    if ((int)$quantity === 0) {
        return "Out of Stock";
    }
    if ((int)$quantity <= (int)$limit) {
        return "Low Stock";
    }
    return "In Stock";
}

function render_header($active_page, $page_title) {
    $header_user = get_current_user_data();
    $header_name = $header_user ? $header_user["name"] : "Inventory Manager";
    $header_user_id = $header_user ? $header_user["id"] : "INV101";
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> - CoreDesk</title>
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
            <small><?php echo e($header_name); ?> (<?php echo e($header_user_id); ?>)</small>
        </div>
        <a href="<?php echo e(url('profile')); ?>" class="user-avatar" title="View Profile">
            <img src="pics/user-face.png" alt="Profile">
        </a>
        <a href="<?php echo e(url('profile')); ?>" class="profile-arrow" title="View Profile">▾</a>
    </div>
</header>
<div class="page-layout">
    <aside class="sidebar">
        <a class="side-link <?php echo $active_page === "dashboard" ? "active" : ""; ?>" href="<?php echo e(url('dashboard')); ?>">Dashboard</a>
        <a class="side-link <?php echo $active_page === "add-product" ? "active" : ""; ?>" href="<?php echo e(url('add-product')); ?>">Add Product</a>
        <a class="side-link <?php echo $active_page === "manage-products" ? "active" : ""; ?>" href="<?php echo e(url('manage-products')); ?>">Manage Products</a>
        <a class="side-link <?php echo $active_page === "stock" ? "active" : ""; ?>" href="<?php echo e(url('stock')); ?>">Stock</a>
        <a class="side-link <?php echo $active_page === "suppliers" ? "active" : ""; ?>" href="<?php echo e(url('suppliers')); ?>">Suppliers</a>
        <a class="side-link <?php echo $active_page === "low-stock" ? "active" : ""; ?>" href="<?php echo e(url('low-stock')); ?>">Low Stock</a>
        <a class="side-link <?php echo $active_page === "settings" ? "active" : ""; ?>" href="<?php echo e(url('settings')); ?>">Settings</a>
        <div class="sidebar-bottom">
            <a class="logout-link" href="<?php echo e(url('logout')); ?>">⇥ &nbsp; Log Out</a>
        </div>
    </aside>
    <main class="main">
        <?php show_message(); ?>
    <?php
}

function render_footer() {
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

function render_view($view_name, $data = [], $active_page = "", $page_title = "CoreDesk", $use_layout = true) {
    extract($data, EXTR_SKIP);

    if ($use_layout) {
        render_header($active_page, $page_title);
    }

    require BASE_PATH . "/views/" . $view_name . ".php";

    if ($use_layout) {
        render_footer();
    }
}
