<?php
require_once BASE_PATH . "/models/ProductModel.php";
require_once BASE_PATH . "/models/UserModel.php";

class ManageProductsController {
    public function index() {
        require_login();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
            $deleted = Product::delete($_POST["delete_id"]);
            if ($deleted) {
                set_message("Product deleted successfully.");
            } else {
                set_message("Cannot delete this product because it is linked to existing orders or customer carts.", "error");
            }
            redirect_to("manage-products");
        }

        $limit = User::getLowStockLimit();
        $stats = Product::getStats($limit);
        $categories = Product::getCategories();

        $search = trim($_GET["search"] ?? "");
        $category_filter = trim($_GET["category"] ?? "");
        $filtered_products = Product::filter($search, $category_filter);

        render_view("manage_products", [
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
