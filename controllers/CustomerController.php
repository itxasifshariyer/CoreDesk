<?php
require_once "config/auth.php";
require_once "models/CustomerModel.php";
requireAdminLogin();

$custPhpMsg = "";
$custPhpSuccess = false;
$enteredCustName = "";
$enteredCustEmail = "";
$enteredCustPhone = "";
$selectedCustTier = "Regular";
$selectedCustStatus = "Active";

$searchQuery = isset($_GET["search"]) ? cleanInput($_GET["search"]) : "";
$tierFilter = isset($_GET["tier"]) ? cleanInput($_GET["tier"]) : "All";
$statusFilter = isset($_GET["status"]) ? cleanInput($_GET["status"]) : "All";

// Handle Add Customer
if (isset($_POST["add_cust_btn"])) {
    $enteredCustName = isset($_POST["cust_name"]) ? cleanInput($_POST["cust_name"]) : "";
    $enteredCustEmail = isset($_POST["cust_email"]) ? cleanInput($_POST["cust_email"]) : "";
    $enteredCustPhone = isset($_POST["cust_phone"]) ? cleanInput($_POST["cust_phone"]) : "";
    $selectedCustTier = isset($_POST["cust_tier"]) ? cleanInput($_POST["cust_tier"]) : "Regular";
    $selectedCustStatus = isset($_POST["cust_status"]) ? cleanInput($_POST["cust_status"]) : "Active";

    $validationError = isValidCustomer(
        $enteredCustName,
        $enteredCustEmail,
        $enteredCustPhone,
        $selectedCustTier,
        $selectedCustStatus
    );

    if ($validationError !== "") {
        $custPhpMsg = $validationError;
        $custPhpSuccess = false;
    } else {
        $newCode = addCustomerToDB(
            $enteredCustName,
            $enteredCustEmail,
            $enteredCustPhone,
            $selectedCustTier,
            $selectedCustStatus
        );
        if ($newCode) {
            $custPhpMsg = "Customer '" . $enteredCustName . "' (" . $newCode . ") added to database!";
            $custPhpSuccess = true;
            $enteredCustName = "";
            $enteredCustEmail = "";
            $enteredCustPhone = "";
        } else {
            $custPhpMsg = "Database Error: Could not add customer.";
            $custPhpSuccess = false;
        }
    }
}

// Handle Update Customer Tier / Status
if (isset($_POST["update_cust_btn"])) {
    $custCode = isset($_POST["cust_code"]) ? cleanInput($_POST["cust_code"]) : "";
    $newTier = isset($_POST["cust_tier"]) ? cleanInput($_POST["cust_tier"]) : "Regular";
    $newStatus = isset($_POST["cust_status"]) ? cleanInput($_POST["cust_status"]) : "Active";

    if ($custCode !== "" && updateCustomerInDB($custCode, $newTier, $newStatus)) {
        $custPhpMsg = "Customer " . $custCode . " updated successfully!";
        $custPhpSuccess = true;
    } else {
        $custPhpMsg = "Database Error: Could not update customer.";
        $custPhpSuccess = false;
    }
}

// Handle Delete Customer
if (isset($_POST["delete_cust_btn"])) {
    $custCode = isset($_POST["cust_code"]) ? cleanInput($_POST["cust_code"]) : "";

    if ($custCode !== "" && deleteCustomerFromDB($custCode)) {
        $custPhpMsg = "Customer " . $custCode . " deleted from database.";
        $custPhpSuccess = true;
    } else {
        $custPhpMsg = "Database Error: Could not delete customer.";
        $custPhpSuccess = false;
    }
}

// Load live customer list from MySQL
$customers = getAllCustomers($searchQuery, $tierFilter, $statusFilter);

// Calculate KPI card counts from live MySQL rows
$totalCount = count($customers);
$activeCount = 0;
$vipCount = 0;

foreach ($customers as $c) {
    if ($c["status"] === "Active") {
        $activeCount++;
    }
    if ($c["tier"] === "VIP") {
        $vipCount++;
    }
}

require "views/admin/customers.view.php";
?>