<?php
session_start();

/*
    Temporary session storage:
    This project does not use MySQL, JSON files, or a data folder yet.
    PHP sessions keep sample and newly entered data temporarily.
    Data is cleared when the user logs out or the session expires.
*/

if (!isset($_SESSION["products"])) {
    $_SESSION["products"] = [
        [
            "id" => "PRD107",
            "name" => "NVIDIA RTX 3060 12GB",
            "brand" => "MSI",
            "category" => "Graphics Card",
            "supplier" => "Digital Parts BD",
            "price" => 56000,
            "quantity" => 12,
            "description" => ""
        ],
        [
            "id" => "PRD101",
            "name" => "NVIDIA RTX 4070 12GB",
            "brand" => "ASUS",
            "category" => "Graphics Card",
            "supplier" => "Tech Source Ltd.",
            "price" => 72000,
            "quantity" => 3,
            "description" => ""
        ],
        [
            "id" => "PRD102",
            "name" => "Ryzen 7 7800X3D",
            "brand" => "AMD",
            "category" => "Processor",
            "supplier" => "Tech Source Ltd.",
            "price" => 46500,
            "quantity" => 16,
            "description" => ""
        ],
        [
            "id" => "PRD103",
            "name" => "Vengeance DDR5 32GB",
            "brand" => "Corsair",
            "category" => "RAM",
            "supplier" => "Digital Parts BD",
            "price" => 14000,
            "quantity" => 3,
            "description" => ""
        ],
        [
            "id" => "PRD104",
            "name" => "990 Pro 2TB NVMe SSD",
            "brand" => "Samsung",
            "category" => "Storage",
            "supplier" => "Tech Source Ltd.",
            "price" => 21000,
            "quantity" => 21,
            "description" => ""
        ],
        [
            "id" => "PRD105",
            "name" => "MAG B650 Tomahawk WiFi",
            "brand" => "MSI",
            "category" => "Motherboard",
            "supplier" => "Digital Parts BD",
            "price" => 28500,
            "quantity" => 9,
            "description" => ""
        ],
        [
            "id" => "PRD106",
            "name" => "RM850e 850W 80+ Gold",
            "brand" => "Corsair",
            "category" => "Power Supply",
            "supplier" => "Digital Parts BD",
            "price" => 15500,
            "quantity" => 0,
            "description" => ""
        ]
    ];
}

if (!isset($_SESSION["suppliers"])) {
    $_SESSION["suppliers"] = [
        [
            "id" => "SUP101",
            "name" => "Tech Source Ltd.",
            "person" => "Rahim Uddin",
            "phone" => "01700000001",
            "email" => "info@techsource.com",
            "address" => ""
        ],
        [
            "id" => "SUP102",
            "name" => "Digital Parts BD",
            "person" => "Karim Hasan",
            "phone" => "01800000002",
            "email" => "sales@digitalparts.com",
            "address" => ""
        ]
    ];
}

if (!isset($_SESSION["users"])) {
    $_SESSION["users"] = [
        [
            "id" => "INV101",
            "name" => "Anik Ahmed",
            "email" => "inventory@coredesk.com",
            "role" => "inventory",
            "password" => '$2y$12$L.PVM/g/.gBLscq.QiExs.EJS0iqY.e/o6DkRVzC2pjUQVVrFr/jW'
        ]
    ];
}

if (!isset($_SESSION["settings"])) {
    $_SESSION["settings"] = ["low_stock_limit" => 5];
}

function load_data($key) {
    return isset($_SESSION[$key]) && is_array($_SESSION[$key]) ? $_SESSION[$key] : [];
}

function save_data($key, $data) {
    $_SESSION[$key] = $data;
    return true;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect_to($page) {
    header("Location: " . $page);
    exit;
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

    $users = load_data("users");
    foreach ($users as $user) {
        if ($user["id"] === $_SESSION["user_id"]) {
            return $user;
        }
    }

    return null;
}

function require_login() {
    if (!get_current_user_data()) {
        redirect_to("login.php");
    }
}

function next_id($items, $prefix) {
    $largest = 100;
    foreach ($items as $item) {
        if (!empty($item["id"]) && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $item["id"], $matches)) {
            $number = (int)$matches[1];
            if ($number > $largest) {
                $largest = $number;
            }
        }
    }
    return $prefix . ($largest + 1);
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

function page_header($active_page, $page_title) {
    $user = get_current_user_data();
    $name = $user ? $user["name"] : "Inventory Manager";
    $user_id = $user ? $user["id"] : "INV101";
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e($page_title); ?> - CoreDesk</title>
        <link rel="stylesheet" href="style.css">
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
                <small><?php echo e($name); ?> (<?php echo e($user_id); ?>)</small>
            </div>
            <a href="profile.php" class="user-avatar" title="View Profile">
                <img src="pics/user-face.png" alt="Profile">
            </a>
            <a href="profile.php" class="profile-arrow" title="View Profile">▾</a>
        </div>
    </header>
    <div class="page-layout">
        <aside class="sidebar">
            <a class="side-link <?php echo $active_page === "dashboard" ? "active" : ""; ?>" href="dashboard.php">Dashboard</a>
            <a class="side-link <?php echo $active_page === "add-product" ? "active" : ""; ?>" href="add-product.php">Add Product</a>
            <a class="side-link <?php echo $active_page === "manage-products" ? "active" : ""; ?>" href="manage-products.php">Manage Products</a>
            <a class="side-link <?php echo $active_page === "stock" ? "active" : ""; ?>" href="stock.php">Stock</a>
            <a class="side-link <?php echo $active_page === "suppliers" ? "active" : ""; ?>" href="suppliers.php">Suppliers</a>
            <a class="side-link <?php echo $active_page === "low-stock" ? "active" : ""; ?>" href="low-stock.php">Low Stock</a>
            <a class="side-link <?php echo $active_page === "settings" ? "active" : ""; ?>" href="settings.php">Settings</a>
            <div class="sidebar-bottom">
                <a class="logout-link" href="logout.php">⇥ &nbsp; Log Out</a>
            </div>
        </aside>
        <main class="main">
            <?php show_message(); ?>
    <?php
}

function page_footer() {
    ?>
        </main>
    </div>
    <footer class="site-footer">
        <span>&copy; 2026 CoreDesk Computer Shop. All Rights Reserved.</span>
        <span>Inventory Manager Panel</span>
    </footer>
    </body>
    </html>
    <?php
}
?>
