<?php
require_once __DIR__ . "/../config/db.php";

// Validate customer input fields
function isValidCustomer($name, $email, $phone, $tier, $status) {
    $allowedTiers = array("Regular", "VIP", "Corporate");
    $allowedStatuses = array("Active", "Inactive", "Blocked");

    if ($name === "" || strlen($name) < 3) {
        return "Customer name must be at least 3 characters.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please provide a valid email address.";
    }
    if ($phone === "" || strlen($phone) < 7) {
        return "Phone number must be at least 7 digits.";
    }
    if (!in_array($tier, $allowedTiers)) {
        return "Invalid customer tier selected.";
    }
    if (!in_array($status, $allowedStatuses)) {
        return "Invalid customer status selected.";
    }
    return "";
}

// Fetch all customers (with optional search, tier, and status filters)
function getAllCustomers($search = "", $tierFilter = "All", $statusFilter = "All") {
    global $conn;

    $sql = "SELECT id, cust_code, full_name, email, phone, tier, orders_count, status 
            FROM customers 
            WHERE 1=1";
    $types = "";
    $params = array();

    if ($search !== "") {
        $like = "%" . $search . "%";
        $sql .= " AND (cust_code LIKE ? OR full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $types .= "ssss";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($tierFilter !== "" && $tierFilter !== "All") {
        $sql .= " AND tier = ?";
        $types .= "s";
        $params[] = $tierFilter;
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
    $customers = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $customers[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $customers;
}

// Generate the next sequential customer code (e.g. CUST105)
function getNextCustCode() {
    global $conn;

    $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM customers");
    $row = mysqli_fetch_assoc($result);
    $nextNum = ($row && $row["max_id"]) ? (101 + intval($row["max_id"])) : 101;
    return "CUST" . $nextNum;
}

// Insert a new customer into MySQL
function addCustomerToDB($name, $email, $phone, $tier, $status) {
    global $conn;

    $custCode = getNextCustCode();
    $ordersCount = 0;
    $sql = "INSERT INTO customers (cust_code, full_name, email, phone, tier, orders_count, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssis", $custCode, $name, $email, $phone, $tier, $ordersCount, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? $custCode : false;
}

// Update a customer's tier and status in MySQL
function updateCustomerInDB($custCode, $tier, $status) {
    global $conn;

    $sql = "UPDATE customers SET tier = ?, status = ? WHERE cust_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $tier, $status, $custCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Delete a customer from MySQL
function deleteCustomerFromDB($custCode) {
    global $conn;

    $sql = "DELETE FROM customers WHERE cust_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $custCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>