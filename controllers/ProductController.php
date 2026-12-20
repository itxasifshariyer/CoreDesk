<?php
require_once "config/auth.php";
require_once "models/ProductModel.php";
requireAdminLogin();

$prodPhpMsg = "";
$prodPhpSuccess = false;
$enteredProdName = "";
$enteredProdBrand = "";
$selectedProdCategory = "Graphics Card";
$enteredProdPrice = "";
$enteredProdStock = "";

$lowStockLimit = 5;
$currency = "Tk";

$searchQuery = isset($_GET["search"]) ? cleanInput($_GET["search"]) : "";
$categoryFilter = isset($_GET["category"]) ? cleanInput($_GET["category"]) : "All";
$stockFilter = isset($_GET["stock_status"]) ? cleanInput($_GET["stock_status"]) : "All";

// Handle Add Product
if (isset($_POST["add_prod_btn"])) {
    $enteredProdName = isset($_POST["prod_name"]) ? cleanInput($_POST["prod_name"]) : "";
    $enteredProdBrand = isset($_POST["prod_brand"]) ? cleanInput($_POST["prod_brand"]) : "";
    $selectedProdCategory = isset($_POST["prod_category"]) ? cleanInput($_POST["prod_category"]) : "Graphics Card";
    $enteredProdPrice = isset($_POST["prod_price"]) ? cleanInput($_POST["prod_price"]) : "";
    $enteredProdStock = isset($_POST["prod_stock"]) ? cleanInput($_POST["prod_stock"]) : "";

    $validationError = isValidProduct(
        $enteredProdName,
        $enteredProdBrand,
        $selectedProdCategory,
        $enteredProdPrice,
        $enteredProdStock
    );

    if ($validationError !== "") {
        $prodPhpMsg = $validationError;
        $prodPhpSuccess = false;
    } else {
        $newCode = addProductToDB(
            $enteredProdName,
            $enteredProdBrand,
            $selectedProdCategory,
            $enteredProdPrice,
            $enteredProdStock
        );
        if ($newCode) {
            $prodPhpMsg = "Product '" . $enteredProdName . "' (" . $newCode . ") added to database!";
            $prodPhpSuccess = true;
            $enteredProdName = "";
            $enteredProdBrand = "";
            $enteredProdPrice = "";
            $enteredProdStock = "";
        } else {
            $prodPhpMsg = "Database Error: Could not add product.";
            $prodPhpSuccess = false;
        }
    }
}

// Handle Stock Adjustment (+1 / -1)
if (isset($_POST["adjust_stock_btn"])) {
    $prodCode = isset($_POST["prod_code"]) ? cleanInput($_POST["prod_code"]) : "";
    $change = isset($_POST["stock_change"]) ? intval($_POST["stock_change"]) : 0;

    if ($prodCode !== "" && $change !== 0) {
        if (adjustProductStockInDB($prodCode, $change)) {
            $prodPhpMsg = "Stock updated for " . $prodCode . ".";
            $prodPhpSuccess = true;
        } else {
            $prodPhpMsg = "Database Error: Could not update stock.";
            $prodPhpSuccess = false;
        }
    }
}

// Handle Delete Product
if (isset($_POST["delete_prod_btn"])) {
    $prodCode = isset($_POST["prod_code"]) ? cleanInput($_POST["prod_code"]) : "";

    if ($prodCode !== "" && deleteProductFromDB($prodCode)) {
        $prodPhpMsg = "Product " . $prodCode . " deleted from database.";
        $prodPhpSuccess = true;
    } else {
        $prodPhpMsg = "Database Error: Could not delete product.";
        $prodPhpSuccess = false;
    }
}

// Load live product list from MySQL
$products = getAllProducts($searchQuery, $categoryFilter, $stockFilter, $lowStockLimit);

// Calculate KPI card counts from live MySQL rows
$totalUnits = 0;
$itemCount = count($products);
$lowStockAlerts = 0;
$totalValue = 0;

foreach ($products as $p) {
    $qty = intval($p["stock"]);
    $price = floatval($p["price"]);
    $totalUnits += $qty;
    $totalValue += ($price * $qty);
    if ($qty <= $lowStockLimit) {
        $lowStockAlerts++;
    }
}

require "views/admin/products.view.php";
?>