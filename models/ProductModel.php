<?php
require_once __DIR__ . "/../config/db.php";

// Validate product input fields
function isValidProduct($name, $brand, $category, $priceRaw, $stockRaw) {
    $allowedCategories = array(
        "Graphics Card",
        "Processor",
        "RAM",
        "SSD / Storage",
        "Motherboard",
        "Power Supply",
        "Cooling",
        "PC Case",
        "Monitor",
        "Peripherals"
    );

    if ($name === "" || strlen($name) < 2) {
        return "Product name must be at least 2 characters.";
    }
    if ($brand === "" || strlen($brand) < 2) {
        return "Brand name must be at least 2 characters.";
    }
    if (!in_array($category, $allowedCategories)) {
        return "Invalid product category selected.";
    }
    if ($priceRaw === "" || !is_numeric($priceRaw) || floatval($priceRaw) < 1) {
        return "Unit price must be at least 1.";
    }
    if ($stockRaw === "" || !is_numeric($stockRaw) || intval($stockRaw) < 0) {
        return "Stock quantity must be 0 or more.";
    }
    return "";
}

// Fetch all products (with optional search, category, and stock status filters)
function getAllProducts($search = "", $categoryFilter = "All", $stockFilter = "All", $lowStockLimit = 5) {
    global $conn;

    $sql = "SELECT id, prod_code, name, brand, category, price, stock 
            FROM products 
            WHERE 1=1";
    $types = "";
    $params = array();

    if ($search !== "") {
        $like = "%" . $search . "%";
        $sql .= " AND (prod_code LIKE ? OR name LIKE ? OR brand LIKE ?)";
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

    if ($stockFilter === "Out of Stock") {
        $sql .= " AND stock <= 0";
    } elseif ($stockFilter === "Low Stock") {
        $sql .= " AND stock > 0 AND stock <= ?";
        $types .= "i";
        $params[] = intval($lowStockLimit);
    } elseif ($stockFilter === "In Stock") {
        $sql .= " AND stock > ?";
        $types .= "i";
        $params[] = intval($lowStockLimit);
    }

    $sql .= " ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $products = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $products;
}

// Generate the next sequential product code (e.g. PRD107)
function getNextProdCode() {
    global $conn;

    $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM products");
    $row = mysqli_fetch_assoc($result);
    $nextNum = ($row && $row["max_id"]) ? (101 + intval($row["max_id"])) : 101;
    return "PRD" . $nextNum;
}

// Insert a new product into MySQL
function addProductToDB($name, $brand, $category, $price, $stock) {
    global $conn;

    $prodCode = getNextProdCode();
    $priceVal = floatval($price);
    $stockVal = intval($stock);

    $sql = "INSERT INTO products (prod_code, name, brand, category, price, stock) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssdi", $prodCode, $name, $brand, $category, $priceVal, $stockVal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? $prodCode : false;
}

// Adjust product stock quantity (+1 / -1) in MySQL, never dropping below 0
function adjustProductStockInDB($prodCode, $change) {
    global $conn;

    $delta = intval($change);
    $sql = "UPDATE products SET stock = GREATEST(0, stock + ?) WHERE prod_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $delta, $prodCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Delete a product from MySQL
function deleteProductFromDB($prodCode) {
    global $conn;

    $sql = "DELETE FROM products WHERE prod_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $prodCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>