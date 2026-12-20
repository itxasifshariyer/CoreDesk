<?php
require_once __DIR__ . "/../config/db.php";

// Validate sale input fields
function isValidSale($customer, $product, $category, $qtyRaw, $amountRaw, $status) {
    $allowedCategories = array("Graphics Card", "Processor", "Memory", "Storage", "Accessories");
    $allowedStatuses = array("Paid", "Pending", "Refunded");

    if ($customer === "" || strlen($customer) < 2) {
        return "Customer name must be at least 2 characters.";
    }
    if ($product === "" || strlen($product) < 2) {
        return "Product name must be at least 2 characters.";
    }
    if (!in_array($category, $allowedCategories)) {
        return "Invalid product category selected.";
    }
    if ($qtyRaw === "" || !is_numeric($qtyRaw) || intval($qtyRaw) < 1) {
        return "Quantity must be at least 1.";
    }
    if ($amountRaw === "" || !is_numeric($amountRaw) || floatval($amountRaw) <= 0) {
        return "Total amount must be greater than 0.";
    }
    if (!in_array($status, $allowedStatuses)) {
        return "Invalid payment status selected.";
    }
    return "";
}

// Fetch all sales (with optional search, category, and payment status filters)
function getAllSales($search = "", $categoryFilter = "All", $statusFilter = "All") {
    global $conn;

    $sql = "SELECT id, order_code, sale_date, customer, product, category, qty, amount, status 
            FROM sales 
            WHERE 1=1";
    $types = "";
    $params = array();

    if ($search !== "") {
        $like = "%" . $search . "%";
        $sql .= " AND (order_code LIKE ? OR customer LIKE ? OR product LIKE ?)";
        $types .= "sss";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($categoryFilter !== "" && $categoryFilter !== "All") {
        $sql .= " AND category = ?";
        $types .= "s";
        $params[] = $categoryFilter;
    }

    if ($statusFilter !== "" && $statusFilter !== "All") {
        $sql .= " AND status = ?";
        $types .= "s";
        $params[] = $statusFilter;
    }

    $sql .= " ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $sales = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $sales[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $sales;
}

// Generate the next sequential order code (e.g. ORD1005)
function getNextOrderCode() {
    global $conn;

    $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM sales");
    $row = mysqli_fetch_assoc($result);
    $nextNum = ($row && $row["max_id"]) ? (1001 + intval($row["max_id"])) : 1001;
    return "ORD" . $nextNum;
}

// Insert a new sale record into MySQL
function addSaleToDB($customer, $product, $category, $qty, $amount, $status) {
    global $conn;

    $orderCode = getNextOrderCode();
    $saleDate = date("Y-m-d");
    $qtyVal = intval($qty);
    $amountVal = floatval($amount);

    $sql = "INSERT INTO sales (order_code, sale_date, customer, product, category, qty, amount, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssids", $orderCode, $saleDate, $customer, $product, $category, $qtyVal, $amountVal, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? $orderCode : false;
}

// Update a sale's payment status in MySQL
function updateSaleStatusInDB($orderCode, $status) {
    global $conn;

    $sql = "UPDATE sales SET status = ? WHERE order_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $status, $orderCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Delete a sale record from MySQL
function deleteSaleFromDB($orderCode) {
    global $conn;

    $sql = "DELETE FROM sales WHERE order_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $orderCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>