<?php
require_once BASE_PATH . "/models/Product.php";
require_once BASE_PATH . "/models/User.php";

class ManageProductsController {
    public function index() {
        require_login();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
            Product::delete($_POST["delete_id"]);
            set_message("Product deleted successfully.");
            redirect_to("manage-products");
        }

        $limit = User::getLowStockLimit();
        $stats = Product::getStats($limit);
        $categories = Product::getCategories();

        $search = trim($_GET["search"] ?? "");
        $category_filter = trim($_GET["category"] ?? "");
        $filtered_products = Product::filter($search, $category_filter);

        render_view("products/manage", [
            "total_products" => $stats["total_products"],
            "total_stock" => $stats["total_stock"],
            "low_count" => $stats["low_count"],
            "limit" => $limit,
            "categories" => $categories,
            "search" => $search,
            "category_filter" => $category_filter,
            "filtered_products" => $filtered_products
        ], "manage-products", "Manage Products");
    }
}
