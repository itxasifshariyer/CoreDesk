<?php
require_once BASE_PATH . "/models/ProductModel.php";
require_once BASE_PATH . "/models/SupplierModel.php";

class EditProductController {
    public function index() {
        require_login();

        $product_id = $_GET["id"] ?? $_POST["productId"] ?? "";
        $product = Product::findById($product_id);

        if (!$product) {
            set_message("Product not found.", "error");
            redirect_to("manage-products");
        }

        $categories = Product::getCategories();
        $suppliers = Supplier::getAll();
        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["productName"] ?? "");
            $brand = trim($_POST["brand"] ?? "");
            $category = trim($_POST["category"] ?? "");
            $supplier = trim($_POST["supplier"] ?? "");
            $price = trim($_POST["price"] ?? "");
            $quantity = trim($_POST["quantity"] ?? "");
            $description = trim($_POST["description"] ?? "");

            if ($name === "" || $brand === "" || $category === "" || $supplier === "" || $price === "" || $quantity === "") {
                $errors[] = "Please fill in all required fields.";
            }
            if ($price !== "" && (!is_numeric($price) || (float)$price <= 0)) {
                $errors[] = "Price must be greater than 0.";
            }
            if ($quantity !== "" && !ctype_digit($quantity)) {
                $errors[] = "Enter a valid stock quantity.";
            }
            if (!Supplier::existsByName($supplier)) {
                $errors[] = "Please select a valid supplier.";
            }

            if (count($errors) === 0) {
                $updated = Product::update($product_id, [
                    "name" => $name,
                    "brand" => $brand,
                    "category" => $category,
                    "supplier" => $supplier,
                    "price" => $price,
                    "quantity" => $quantity,
                    "description" => $description
                ]);

                if ($updated) {
                    set_message("Product updated successfully.");
                    redirect_to("manage-products");
                } else {
                    $errors[] = "Could not update product.";
                }
            }

            $product = array_merge($product, [
                "name" => $name,
                "brand" => $brand,
                "category" => $category,
                "supplier" => $supplier,
                "price" => $price,
                "quantity" => $quantity,
                "description" => $description
            ]);
        }

        render_view("edit_product", [
            "product" => $product,
            "categories" => $categories,
            "suppliers" => $suppliers,
            "errors" => $errors
        ], "manage-products", "Edit Product");
    }
}
