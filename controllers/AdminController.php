<?php
require_once "config/auth.php";
require_once "config/db.php";
require_once "models/SettingsModel.php";
requireAdminLogin();

$page = isset($_GET["page"]) ? $_GET["page"] : "dashboard";

if ($page === "dashboard") {
    global $conn;

    // 1. Load live shop settings (for low stock threshold & dashboard alert toggle)
    $settings = getShopSettings();
    $lowStockLimit = intval($settings["low_stock_limit"]);
    $showLowStockAlert = intval($settings["low_stock_alert_toggle"]) === 1;

    // 2. Total Stock Items (sum of stock in products table)
    $totalStockUnits = 0;
    $resStock = mysqli_query($conn, "SELECT COALESCE(SUM(stock), 0) AS total_units FROM products");
    if ($resStock && $row = mysqli_fetch_assoc($resStock)) {
        $totalStockUnits = intval($row["total_units"]);
    }

    // 3. Active Customers (count of Active customers)
    $activeCustomers = 0;
    $resCust = mysqli_query($conn, "SELECT COUNT(*) AS total_active FROM customers WHERE status = 'Active'");
    if ($resCust && $row = mysqli_fetch_assoc($resCust)) {
        $activeCustomers = intval($row["total_active"]);
    }

    // 4. Pending Orders (count of Pending sales)
    $pendingOrders = 0;
    $resOrders = mysqli_query($conn, "SELECT COUNT(*) AS total_pending FROM sales WHERE status = 'Pending'");
    if ($resOrders && $row = mysqli_fetch_assoc($resOrders)) {
        $pendingOrders = intval($row["total_pending"]);
    }

    // 5. Low Stock Alert Preview (products at or below low_stock_limit)
    $lowStockProducts = array();
    if ($showLowStockAlert) {
        $stmt = mysqli_prepare($conn, "SELECT name, category, stock FROM products WHERE stock <= ? ORDER BY stock ASC LIMIT 5");
        mysqli_stmt_bind_param($stmt, "i", $lowStockLimit);
        mysqli_stmt_execute($stmt);
        $resLow = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($resLow)) {
            $lowStockProducts[] = $row;
        }
        mysqli_stmt_close($stmt);
    }

    require "views/admin/dashboard.view.php";
} elseif ($page === "settings") {
    require "controllers/SettingsController.php";
} elseif ($page === "profile") {
    require "controllers/ProfileController.php";
} else {
    header("Location: index.php?page=dashboard");
    exit();
}
?>