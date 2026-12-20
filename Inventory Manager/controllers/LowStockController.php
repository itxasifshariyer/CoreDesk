<?php
require_once BASE_PATH . "/models/ProductModel.php";
require_once BASE_PATH . "/models/UserModel.php";

class LowStockController {
    public function index() {
        require_login();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $new_limit = trim($_POST["limit"] ?? "");
            if ($new_limit === "" || !ctype_digit($new_limit)) {
                set_message("Enter a valid stock alert number.", "error");
            } else {
                if (User::saveLowStockLimit($new_limit)) {
                    set_message("Stock alert limit updated successfully.");
                } else {
                    set_message("Could not save the stock alert limit.", "error");
                }
            }
            redirect_to("low-stock");
        }

        $limit = User::getLowStockLimit();
        $low_products = Product::getLowStock($limit);
        $out_count = 0;

        foreach ($low_products as $product) {
            if ((int)$product["quantity"] === 0) {
                $out_count++;
            }
        }

        render_view("low_stock", [
            "limit" => $limit,
            "low_products" => $low_products,
            "out_count" => $out_count
        ], "low-stock", "Low Stock Products");
    }
}
