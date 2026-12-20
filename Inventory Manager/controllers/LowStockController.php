<?php
require_once "models/LowStockModel.php";

checkLogin($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_limit = trim($_POST["limit"]);

    if ($new_limit == "" || !ctype_digit($new_limit)) {
        setMessage("Enter a valid stock alert number.", "error");
    } else {
        if (updateStockLimit($conn, $new_limit)) {
            setMessage("Stock alert limit updated successfully.");
        } else {
            setMessage("Could not save the stock alert limit.", "error");
        }
    }
    goToPage("lowstock");
}

$limit = getCurrentStockLimit($conn);
$low_products = getProductsLowInStock($conn, $limit);
$out_count = 0;

foreach ($low_products as $product) {
    if ($product["quantity"] == 0) {
        $out_count = $out_count + 1;
    }
}

showHeader($conn, "lowstock", "Low Stock Products");
require "views/lowstock.php";
showFooter();
?>
