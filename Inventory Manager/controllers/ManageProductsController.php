<?php
require_once "models/ProductModel.php";
require_once "models/UserModel.php";

checkLogin($conn);

// Delete product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    $deleted = deleteProduct($conn, $_POST["delete_id"]);
    if ($deleted) {
        setMessage("Product deleted successfully.");
    } else {
        setMessage("Cannot delete this product because it is used in orders or cart.", "error");
    }
    goToPage("manageproducts");
}

$limit = getLowStockLimit($conn);
$allProducts = getAllProducts($conn);
$categories = getAllCategories($conn);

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

$filtered_products = searchProducts($conn, $search, $category_filter);

showHeader($conn, "manageproducts", "Manage Products");
require "views/manageproducts.php";
showFooter();
?>
