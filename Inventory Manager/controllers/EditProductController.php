<?php
require_once "models/ProductModel.php";
require_once "models/SupplierModel.php";

checkLogin($conn);

$product_id = "";
if (isset($_GET["id"])) {
    $product_id = $_GET["id"];
} elseif (isset($_POST["productId"])) {
    $product_id = $_POST["productId"];
}

$product = getProductById($conn, $product_id);

if ($product == null) {
    setMessage("Product not found.", "error");
    goToPage("manageproducts");
}

$categories = getAllCategories($conn);
$suppliers = getAllSuppliers($conn);
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["productName"]);
    $brand = trim($_POST["brand"]);
    $category = trim($_POST["category"]);
    $supplier = trim($_POST["supplier"]);
    $price = trim($_POST["price"]);
    $quantity = trim($_POST["quantity"]);
    $description = trim($_POST["description"]);

    if ($name == "" || $brand == "" || $category == "" || $supplier == "" || $price == "" || $quantity == "") {
        $errors[] = "Please fill in all required fields.";
    }
    if ($price != "" && (!is_numeric($price) || $price <= 0)) {
        $errors[] = "Price must be greater than 0.";
    }
    if ($quantity != "" && !ctype_digit($quantity)) {
        $errors[] = "Enter a valid stock quantity.";
    }
    if (!supplierExists($conn, $supplier)) {
        $errors[] = "Please select a valid supplier.";
    }

    if (count($errors) == 0) {
        $updated = updateProduct($conn, $product_id, $name, $brand, $category, $supplier, $price, $quantity, $description);
        if ($updated) {
            setMessage("Product updated successfully.");
            goToPage("manageproducts");
        } else {
            $errors[] = "Could not update product.";
        }
    }

    $product["name"] = $name;
    $product["brand"] = $brand;
    $product["category"] = $category;
    $product["supplier"] = $supplier;
    $product["price"] = $price;
    $product["quantity"] = $quantity;
    $product["description"] = $description;
}

showHeader($conn, "manageproducts", "Edit Product");
require "views/editproduct.php";
showFooter();
?>
