<?php
require_once "db.php";

$page = "";
if (isset($_GET["page"])) {
    $page = $_GET["page"];
}

if ($page == "") {
    if (isInventoryManagerLoggedIn($conn)) {
        $page = "dashboard";
    } else {
        header("Location: ../index.php");
        exit;
    }
}

if ($page == "login") {
    header("Location: ../index.php");
    exit;
} elseif ($page == "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: ../index.php");
    exit;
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
    header("Location: ../index.php");
    exit;
}
?>
