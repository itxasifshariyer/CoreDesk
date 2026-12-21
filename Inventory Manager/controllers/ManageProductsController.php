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

// ajax live search
if (isset($_GET["ajax"]) && $_GET["ajax"] == "1") {
    if (count($filtered_products) > 0) {
        foreach ($filtered_products as $product) {
            $status = getStockStatus($product["quantity"], $limit);
            $statusClass = ($status == "In Stock") ? "good" : "low";
            echo "<tr>";
            echo "<td>" . show($product["id"]) . "</td>";
            echo "<td>" . show($product["name"]) . "</td>";
            echo "<td>" . show($product["brand"]) . "</td>";
            echo "<td>" . show($product["category"]) . "</td>";
            echo "<td>Tk " . number_format((float)$product["price"], 2) . "</td>";
            echo "<td>" . (int)$product["quantity"] . "</td>";
            echo "<td class=\"" . $statusClass . "\">" . show($status) . "</td>";
            echo "<td>";
            echo "<a class=\"outline-link\" href=\"" . pageLink('editproduct', $product['id']) . "\">Edit</a> ";
            echo "<form method=\"post\" action=\"" . pageLink('manageproducts') . "\" style=\"display:inline;\" onsubmit=\"return confirmDelete('Delete this product?');\">";
            echo "<input type=\"hidden\" name=\"delete_id\" value=\"" . show($product["id"]) . "\">";
            echo "<button type=\"submit\" class=\"danger small\">Delete</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan=\"8\">No products found.</td></tr>";
    }
    exit;
}

showHeader($conn, "manageproducts", "Manage Products");
require "views/manageproducts.php";
showFooter();
?>
