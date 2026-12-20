<?php
require_once "config/auth.php";
require_once "models/SaleModel.php";
requireAdminLogin();

$salesPhpMsg = "";
$salesPhpSuccess = false;
$enteredSaleCustomer = "";
$enteredSaleProduct = "";
$selectedSaleCategory = "Graphics Card";
$enteredSaleQty = "1";
$enteredSaleAmount = "";
$selectedSaleStatus = "Paid";

$currency = "Tk";

$searchQuery = isset($_GET["search"]) ? cleanInput($_GET["search"]) : "";
$categoryFilter = isset($_GET["category"]) ? cleanInput($_GET["category"]) : "All";
$statusFilter = isset($_GET["status"]) ? cleanInput($_GET["status"]) : "All";

// Handle Add Sale
if (isset($_POST["add_sale_btn"])) {
    $enteredSaleCustomer = isset($_POST["sale_customer"]) ? cleanInput($_POST["sale_customer"]) : "";
    $enteredSaleProduct = isset($_POST["sale_product"]) ? cleanInput($_POST["sale_product"]) : "";
    $selectedSaleCategory = isset($_POST["sale_category"]) ? cleanInput($_POST["sale_category"]) : "Graphics Card";
    $enteredSaleQty = isset($_POST["sale_qty"]) ? cleanInput($_POST["sale_qty"]) : "1";
    $enteredSaleAmount = isset($_POST["sale_amount"]) ? cleanInput($_POST["sale_amount"]) : "";
    $selectedSaleStatus = isset($_POST["sale_status"]) ? cleanInput($_POST["sale_status"]) : "Paid";

    $validationError = isValidSale(
        $enteredSaleCustomer,
        $enteredSaleProduct,
        $selectedSaleCategory,
        $enteredSaleQty,
        $enteredSaleAmount,
        $selectedSaleStatus
    );

    if ($validationError !== "") {
        $salesPhpMsg = $validationError;
        $salesPhpSuccess = false;
    } else {
        $newOrderCode = addSaleToDB(
            $enteredSaleCustomer,
            $enteredSaleProduct,
            $selectedSaleCategory,
            $enteredSaleQty,
            $enteredSaleAmount,
            $selectedSaleStatus
        );
        if ($newOrderCode) {
            $salesPhpMsg = "Sale '" . $enteredSaleProduct . "' (" . $newOrderCode . ") recorded to database!";
            $salesPhpSuccess = true;
            $enteredSaleCustomer = "";
            $enteredSaleProduct = "";
            $enteredSaleQty = "1";
            $enteredSaleAmount = "";
        } else {
            $salesPhpMsg = "Database Error: Could not record sale.";
            $salesPhpSuccess = false;
        }
    }
}

// Handle Update Sale Status
if (isset($_POST["update_sale_btn"])) {
    $orderCode = isset($_POST["order_code"]) ? cleanInput($_POST["order_code"]) : "";
    $newStatus = isset($_POST["sale_status"]) ? cleanInput($_POST["sale_status"]) : "Paid";

    if ($orderCode !== "" && updateSaleStatusInDB($orderCode, $newStatus)) {
        $salesPhpMsg = "Order " . $orderCode . " status updated to " . $newStatus . ".";
        $salesPhpSuccess = true;
    } else {
        $salesPhpMsg = "Database Error: Could not update order status.";
        $salesPhpSuccess = false;
    }
}

// Handle Delete Sale
if (isset($_POST["delete_sale_btn"])) {
    $orderCode = isset($_POST["order_code"]) ? cleanInput($_POST["order_code"]) : "";

    if ($orderCode !== "" && deleteSaleFromDB($orderCode)) {
        $salesPhpMsg = "Order " . $orderCode . " deleted from database.";
        $salesPhpSuccess = true;
    } else {
        $salesPhpMsg = "Database Error: Could not delete order.";
        $salesPhpSuccess = false;
    }
}

// Load live sales list from MySQL
$sales = getAllSales($searchQuery, $categoryFilter, $statusFilter);

// Calculate KPI card counts from live MySQL rows
$totalRevenue = 0;
$totalTransactions = count($sales);
$totalUnitsSold = 0;

foreach ($sales as $s) {
    if ($s["status"] !== "Refunded") {
        $totalRevenue += floatval($s["amount"]);
        $totalUnitsSold += intval($s["qty"]);
    }
}

require "views/admin/sales.view.php";
?>