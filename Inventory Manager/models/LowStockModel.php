<?php
function getCurrentStockLimit($conn) {
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'low_stock_limit'");
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        return (int)$row["setting_value"];
    }
    return 5;
}

function updateStockLimit($conn, $limit) {
    $limit = (int)$limit;
    $sql = "INSERT INTO settings (setting_key, setting_value)
            VALUES ('low_stock_limit', '$limit')
            ON DUPLICATE KEY UPDATE setting_value = '$limit'";
    return mysqli_query($conn, $sql);
}

function getProductsLowInStock($conn, $limit) {
    $limit = (int)$limit;
    $list = [];
    $sql = "SELECT p.id, p.name, c.name AS category, p.stock AS quantity
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.stock <= $limit
            ORDER BY p.stock ASC, p.id ASC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}
?>
