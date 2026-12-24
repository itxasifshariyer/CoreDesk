<?php
function getDashboardProducts($conn) {
    $list = [];
    $sql = "SELECT p.id, p.name, c.name AS category, p.stock AS quantity
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.id ASC";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

function getDashboardSupplierCount($conn) {
    $sql = "SELECT COUNT(*) AS total FROM suppliers";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return (int)$row["total"];
}

function getDashboardStockLimit($conn) {
    $sql = "SELECT setting_value FROM settings WHERE setting_key = 'low_stock_limit'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        return (int)$row["setting_value"];
    }
    return 5;
}
?>
