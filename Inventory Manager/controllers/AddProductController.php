<?php
require_once "models/AddProductModel.php";

checkLogin($conn);

$errors = [];
$name = "";
$brand = "";
$category = "";
$supplier = "";
$price = "";
$quantity = "";
$description = "";

$categories = getAddProductCategories($conn);
$suppliers = getAddProductSuppliers($conn);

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
    if (!checkAddProductSupplier($conn, $supplier)) {
        $errors[] = "Please select a valid supplier.";
    }

    if (count($errors) == 0) {
        $saved = insertNewProduct($conn, $name, $brand, $category, $supplier, $price, $quantity, $description);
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
