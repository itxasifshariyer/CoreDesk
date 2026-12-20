<?php
require_once "db.php";

$page = "";
if (isset($_GET["page"])) {
    $page = $_GET["page"];
}

if ($page == "") {
    if (getLoggedInUser($conn) != null) {
        $page = "dashboard";
    } else {
        $page = "login";
    }
}

if ($page == "login" || $page == "logout") {
    require_once "Controllers/AuthController.php";
} elseif ($page == "dashboard") {
    require_once "Controllers/DashboardController.php";
} elseif ($page == "addproduct") {
    require_once "Controllers/AddProductController.php";
} elseif ($page == "manageproducts") {
    require_once "Controllers/ManageProductsController.php";
} elseif ($page == "editproduct") {
    require_once "Controllers/EditProductController.php";
} elseif ($page == "stock") {
    require_once "Controllers/StockController.php";
} elseif ($page == "lowstock") {
    require_once "Controllers/LowStockController.php";
} elseif ($page == "suppliers") {
    require_once "Controllers/SuppliersController.php";
} elseif ($page == "settings") {
    require_once "Controllers/SettingsController.php";
} elseif ($page == "profile") {
    require_once "Controllers/ProfileController.php";
} else {
    goToPage("login");
}
?>
