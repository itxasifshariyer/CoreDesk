<?php
require_once "models/ProductModel.php";
require_once "models/SupplierModel.php";

checkLogin($conn);

$errors = [];
$name = "";
$brand = "";
$category = "";
$supplier = "";
$price = "";
$quantity = "";
$description = "";

$categories = getAllCategories($conn);
$suppliers = getAllSuppliers($conn);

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
        $saved = addProduct($conn, $name, $brand, $category, $supplier, $price, $quantity, $description);
        if ($saved) {
            setMessage("Product added successfully.");
            goToPage("manageproducts");
        } else {
            $errors[] = "Could not save product.";
        }
    }
}

showHeader($conn, "addproduct", "Add Product");
require "views/addproduct.php";
showFooter();
?>
