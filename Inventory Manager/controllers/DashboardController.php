<?php
require_once "models/ProductModel.php";
require_once "models/SupplierModel.php";
require_once "models/UserModel.php";

checkLogin($conn);

$limit = getLowStockLimit($conn);
$products = getAllProducts($conn);
$suppliers = getAllSuppliers($conn);

$total_products = count($products);
$supplier_count = count($suppliers);
$total_stock = 0;
$out_products = 0;
$low_products = [];

foreach ($products as $product) {
    $qty = (int)$product["quantity"];
    $total_stock = $total_stock + $qty;

    if ($qty == 0) {
        $out_products = $out_products + 1;
        $low_products[] = $product;
    } elseif ($qty <= $limit) {
        $low_products[] = $product;
    }
}

showHeader($conn, "dashboard", "Dashboard");
require "views/dashboard.php";
showFooter();
?>
