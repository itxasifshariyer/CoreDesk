<?php
function getProductForEdit($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT p.id, p.name, p.brand, c.name AS category, s.name AS supplier,
                   p.price, p.stock AS quantity, p.description
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            WHERE p.id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function getEditCategories($conn) {
    $list = [];
    $result = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row["name"];
    }
    return $list;
}

function getEditSuppliers($conn) {
    $list = [];
    $result = mysqli_query($conn, "SELECT id, name FROM suppliers ORDER BY id ASC");
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

function checkEditSupplier($conn, $name) {
    $name = mysqli_real_escape_string($conn, $name);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM suppliers WHERE name = '$name'"));
    return $row ? true : false;
}

function saveEditedProduct($conn, $id, $name, $brand, $category, $supplier, $price, $qty, $description) {
    $categoryEsc = mysqli_real_escape_string($conn, $category);
    $catRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM categories WHERE name = '$categoryEsc'"));
    $categoryId = $catRow ? (int)$catRow["id"] : 0;

    $supplierEsc = mysqli_real_escape_string($conn, $supplier);
    $supRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM suppliers WHERE name = '$supplierEsc'"));
    $supplierId = $supRow ? (int)$supRow["id"] : 0;

    if ($categoryId == 0 || $supplierId == 0) {
        return false;
    }

    $id = (int)$id;
    $name = mysqli_real_escape_string($conn, $name);
    $brand = mysqli_real_escape_string($conn, $brand);
    $description = mysqli_real_escape_string($conn, $description);
    $price = (float)$price;
    $qty = (int)$qty;

    $sql = "UPDATE products
            SET name = '$name', brand = '$brand', category_id = $categoryId,
                supplier_id = $supplierId, description = '$description',
                price = $price, stock = $qty
            WHERE id = $id";
    return mysqli_query($conn, $sql);
}
?>
