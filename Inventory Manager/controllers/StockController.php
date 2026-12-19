<?php
require_once BASE_PATH . "/models/Product.php";

class StockController {
    public function index() {
        require_login();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $product_id = $_POST["product_id"] ?? "";
            $quantity = trim($_POST["quantity"] ?? "");
            $price = trim($_POST["price"] ?? "");

            if ($quantity === "" || !ctype_digit($quantity)) {
                set_message("Enter a valid stock quantity.", "error");
                redirect_to("stock");
            }

            if ($price === "" || !is_numeric($price) || (float)$price <= 0) {
                set_message("Price must be greater than 0.", "error");
                redirect_to("stock");
            }

            if (Product::updateStock($product_id, $quantity, $price)) {
                set_message("Stock and price updated successfully.");
            } else {
                set_message("Product not found or could not be updated.", "error");
            }

            redirect_to("stock");
        }

        $products = Product::getAll();

        render_view("stock/index", [
            "products" => $products
        ], "stock", "Stock Management");
    }
}
