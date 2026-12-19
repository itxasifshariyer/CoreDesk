<?php
require_once __DIR__ . "/config/config.php";

$page = $_GET["page"] ?? "";

if ($page === "") {
    $page = get_current_user_data() ? "dashboard" : "login";
}

switch ($page) {
    case "login":
        require_once BASE_PATH . "/controllers/AuthController.php";
        (new AuthController())->login();
        break;

    case "logout":
        require_once BASE_PATH . "/controllers/AuthController.php";
        (new AuthController())->logout();
        break;

    case "dashboard":
        require_once BASE_PATH . "/controllers/DashboardController.php";
        (new DashboardController())->index();
        break;

    case "add-product":
        require_once BASE_PATH . "/controllers/AddProductController.php";
        (new AddProductController())->index();
        break;

    case "manage-products":
        require_once BASE_PATH . "/controllers/ManageProductsController.php";
        (new ManageProductsController())->index();
        break;

    case "edit-product":
        require_once BASE_PATH . "/controllers/EditProductController.php";
        (new EditProductController())->index();
        break;

    case "stock":
        require_once BASE_PATH . "/controllers/StockController.php";
        (new StockController())->index();
        break;

    case "low-stock":
        require_once BASE_PATH . "/controllers/LowStockController.php";
        (new LowStockController())->index();
        break;

    case "suppliers":
        require_once BASE_PATH . "/controllers/SuppliersController.php";
        (new SuppliersController())->index();
        break;

    case "settings":
        require_once BASE_PATH . "/controllers/SettingsController.php";
        (new SettingsController())->index();
        break;

    case "profile":
        require_once BASE_PATH . "/controllers/ProfileController.php";
        (new ProfileController())->index();
        break;

    default:
        redirect_to(get_current_user_data() ? "dashboard" : "login");
        break;
}
