<?php
function getManageCategories($conn) {
    $list = [];
    $result = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row["name"];
    }
    return $list;
}

function getManageStockLimit($conn) {
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'low_stock_limit'");
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        return (int)$row["setting_value"];
    }
    return 5;
}

function getManageProducts($conn) {
    $list = [];
    $sql = "SELECT p.id, p.name, p.brand, c.name AS category, s.name AS supplier,
                   p.price, p.stock AS quantity, p.description
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            ORDER BY p.id ASC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

function filterManageProducts($conn, $search, $category) {
    $allProducts = getManageProducts($conn);
    $result = [];

    foreach ($allProducts as $product) {
        $matchSearch = true;
        if ($search != "") {
            $s = strtolower($search);
            $idText = strtolower((string)$product["id"]);
            $nameText = strtolower($product["name"]);
            $brandText = strtolower((string)$product["brand"]);

            if (strpos($idText, $s) === false && strpos($nameText, $s) === false && strpos($brandText, $s) === false) {
                $matchSearch = false;
            }
        }

        $matchCategory = true;
        if ($category != "" && $product["category"] != $category) {
            $matchCategory = false;
        }

        if ($matchSearch && $matchCategory) {
            $result[] = $product;
        }
    }
    return $result;
}

// skip delete if used in order/cart
function removeProduct($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);

    $row1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM order_items WHERE product_id = '$id'"));
    if ($row1["total"] > 0) {
        return false;
    }

    $row2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cart_items WHERE product_id = '$id'"));
    if ($row2["total"] > 0) {
        return false;
    }

    return mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");
}
?>
