<?php
require_once BASE_PATH . "/models/ProductModel.php";
require_once BASE_PATH . "/models/SupplierModel.php";

class AddProductController {
    public function index() {
        require_login();

        $errors = [];
        $name = "";
        $brand = "";
        $category = "";
        $supplier = "";
        $price = "";
        $quantity = "";
        $description = "";

        $categories = Product::getCategories();
        $suppliers = Supplier::getAll();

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
                $saved = Product::add([
                    "name" => $name,
                    "brand" => $brand,
                    "category" => $category,
                    "supplier" => $supplier,
                    "price" => $price,
                    "quantity" => $quantity,
                    "description" => $description
                ]);

                if ($saved) {
                    set_message("Product added successfully.");
                    redirect_to("manage-products");
                } else {
                    $errors[] = "Could not save product. Check the data folder permission.";
                }
            }
        }

        render_view("add_product", [
            "errors" => $errors,
            "name" => $name,
            "brand" => $brand,
            "category" => $category,
            "supplier" => $supplier,
            "price" => $price,
            "quantity" => $quantity,
            "description" => $description,
            "categories" => $categories,
            "suppliers" => $suppliers
        ], "add-product", "Add Product");
    }
}
