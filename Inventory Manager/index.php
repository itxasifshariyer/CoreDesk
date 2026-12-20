<?php
require_once __DIR__ . "/db.php";

$page = $_GET["page"] ?? "";

if ($page === "") {
    $page = get_current_user_data() ? "dashboard" : "login";
}

switch ($page) {
    case "login":
        require_once BASE_PATH . "/Controllers/AuthController.php";
        (new AuthController())->login();
        break;

    case "logout":
        require_once BASE_PATH . "/Controllers/AuthController.php";
        (new AuthController())->logout();
        break;

    case "dashboard":
        require_once BASE_PATH . "/Controllers/DashboardController.php";
        (new DashboardController())->index();
        break;

    case "add-product":
        require_once BASE_PATH . "/Controllers/AddProductController.php";
        (new AddProductController())->index();
        break;

    case "manage-products":
        require_once BASE_PATH . "/Controllers/ManageProductsController.php";
        (new ManageProductsController())->index();
        break;

    case "edit-product":
        require_once BASE_PATH . "/Controllers/EditProductController.php";
        (new EditProductController())->index();
        break;

    case "stock":
        require_once BASE_PATH . "/Controllers/StockController.php";
        (new StockController())->index();
        break;

    case "low-stock":
        require_once BASE_PATH . "/Controllers/LowStockController.php";
        (new LowStockController())->index();
        break;

    case "suppliers":
        require_once BASE_PATH . "/Controllers/SuppliersController.php";
        (new SuppliersController())->index();
        break;

    case "settings":
        require_once BASE_PATH . "/Controllers/SettingsController.php";
        (new SettingsController())->index();
        break;

    case "profile":
        require_once BASE_PATH . "/Controllers/ProfileController.php";
        (new ProfileController())->index();
        break;

    default:
        redirect_to(get_current_user_data() ? "dashboard" : "login");
        break;
}
