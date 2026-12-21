<?php
function getAddProductCategories($conn) {
    $list = [];
    $result = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row["name"];
    }
    return $list;
}

function getAddProductSuppliers($conn) {
    $list = [];
    $result = mysqli_query($conn, "SELECT id, name FROM suppliers ORDER BY id ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

function checkAddProductSupplier($conn, $name) {
    $name = mysqli_real_escape_string($conn, $name);
    $result = mysqli_query($conn, "SELECT id FROM suppliers WHERE name = '$name'");
    $row = mysqli_fetch_assoc($result);
    return $row ? true : false;
}

function productIdExistsForAdd($conn, $productId) {
    $productId = mysqli_real_escape_string($conn, $productId);
    $result = mysqli_query($conn, "SELECT id FROM products WHERE UPPER(id) = UPPER('$productId') LIMIT 1");
    $row = mysqli_fetch_assoc($result);
    return $row ? true : false;
}

function insertNewProduct($conn, $productId, $name, $brand, $category, $supplier, $price, $qty, $description) {
    $categoryEsc = mysqli_real_escape_string($conn, $category);
    $catRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM categories WHERE name = '$categoryEsc'"));
    $categoryId = $catRow ? (int)$catRow["id"] : 0;

    $supplierEsc = mysqli_real_escape_string($conn, $supplier);
    $supRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM suppliers WHERE name = '$supplierEsc'"));
    $supplierId = $supRow ? (int)$supRow["id"] : 0;

    if ($categoryId == 0 || $supplierId == 0) {
        return false;
    }

    $productId = mysqli_real_escape_string($conn, $productId);
    $name = mysqli_real_escape_string($conn, $name);
    $brand = mysqli_real_escape_string($conn, $brand);
    $description = mysqli_real_escape_string($conn, $description);
    $price = (float)$price;
    $qty = (int)$qty;

    $sql = "INSERT INTO products (id, name, brand, category_id, supplier_id, description, price, stock, status)
            VALUES ('$productId', '$name', '$brand', $categoryId, $supplierId, '$description', $price, $qty, 'Active')";
    return mysqli_query($conn, $sql);
}
?>
