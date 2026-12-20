<?php
require_once "models/ProductModel.php";

checkLogin($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST["product_id"];
    $quantity = trim($_POST["quantity"]);
    $price = trim($_POST["price"]);

    if ($quantity == "" || !ctype_digit($quantity)) {
        setMessage("Enter a valid stock quantity.", "error");
        goToPage("stock");
    }

    if ($price == "" || !is_numeric($price) || $price <= 0) {
        setMessage("Price must be greater than 0.", "error");
        goToPage("stock");
    }

    if (updateProductStock($conn, $product_id, $quantity, $price)) {
        setMessage("Stock and price updated successfully.");
    } else {
        setMessage("Product not found or could not be updated.", "error");
    }

    goToPage("stock");
}

$products = getAllProducts($conn);

showHeader($conn, "stock", "Stock Management");
require "views/stock.php";
showFooter();
?>
