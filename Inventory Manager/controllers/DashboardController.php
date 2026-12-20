<?php
require_once BASE_PATH . "/models/ProductModel.php";
require_once BASE_PATH . "/models/SupplierModel.php";
require_once BASE_PATH . "/models/UserModel.php";

class DashboardController {
    public function index() {
        require_login();

        $limit = User::getLowStockLimit();
        $stats = Product::getStats($limit);
        $suppliers = Supplier::getAll();

        render_view("dashboard", [
            "total_products" => $stats["total_products"],
            "total_stock" => $stats["total_stock"],
            "low_products" => $stats["low_products"],
            "out_products" => $stats["out_count"],
            "supplier_count" => count($suppliers),
            "limit" => $limit
        ], "dashboard", "Dashboard");
    }
}
