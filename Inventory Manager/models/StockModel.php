<?php
function getStockProducts($conn) {
    $list = [];
    $sql = "SELECT id, name, stock AS quantity, price FROM products ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

function updateStockAndPrice($conn, $id, $qty, $price) {
    $id = mysqli_real_escape_string($conn, $id);
    $qty = (int)$qty;
    $price = (float)$price;

    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM products WHERE id = '$id'"));
    if (!$check) {
        return false;
    }

    $sql = "UPDATE products SET stock = $qty, price = $price WHERE id = '$id'";
    return mysqli_query($conn, $sql);
}
?>
