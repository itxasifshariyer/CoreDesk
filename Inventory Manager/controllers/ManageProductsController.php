<?php
require_once "models/ManageProductsModel.php";

checkLogin($conn);

// delete product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $deleted = removeProduct($conn, $_POST["delete_id"]);
    if ($deleted) {
        setMessage("Product deleted successfully.");
    } else {
        setMessage("Cannot delete this product because it is used in orders or cart.", "error");
    }
    goToPage("manageproducts");
}

$limit = getManageStockLimit($conn);
$allProducts = getManageProducts($conn);
$categories = getManageCategories($conn);

$total_products = count($allProducts);
$total_stock = 0;
$low_count = 0;

foreach ($allProducts as $product) {
    $total_stock = $total_stock + (int)$product["quantity"];
    if ($product["quantity"] <= $limit) {
        $low_count = $low_count + 1;
    }
}

$search = "";
$category_filter = "";
if (isset($_GET["search"])) { $search = trim($_GET["search"]); }
if (isset($_GET["category"])) { $category_filter = trim($_GET["category"]); }

$filtered_products = filterManageProducts($conn, $search, $category_filter);

showHeader($conn, "manageproducts", "Manage Products");
require "views/manageproducts.php";
showFooter();
?>
