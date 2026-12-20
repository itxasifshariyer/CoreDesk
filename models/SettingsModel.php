<?php
require_once __DIR__ . "/../config/db.php";

// Validate shop information fields
function isValidShopSettings($name, $email, $phone, $address, $taxRaw) {
    if ($name === "") {
        return "Server Validation: Shop Name cannot be empty.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Server Validation: Please enter a valid Support Email address.";
    }
    if ($phone === "") {
        return "Server Validation: Contact Phone cannot be empty.";
    }
    if ($address === "") {
        return "Server Validation: Shop Address cannot be empty.";
    }
    if ($taxRaw === "" || !is_numeric($taxRaw) || floatval($taxRaw) < 0 || floatval($taxRaw) > 100) {
        return "Server Validation: Default VAT / Tax must be between 0% and 100%.";
    }
    return "";
}

// Validate inventory & system preference fields
function isValidPreferences($lowStockRaw, $warrantyRaw) {
    if ($lowStockRaw === "" || !is_numeric($lowStockRaw) || intval($lowStockRaw) < 1 || intval($lowStockRaw) > 50) {
        return "Server Validation: Low Stock Alert Threshold must be between 1 and 50 units.";
    }
    if ($warrantyRaw === "" || !is_numeric($warrantyRaw) || intval($warrantyRaw) < 0 || intval($warrantyRaw) > 60) {
        return "Server Validation: Default Component Warranty must be between 0 and 60 months.";
    }
    return "";
}

// Validate admin password update fields against live DB
function isValidPasswordUpdate($userid, $currentPass, $newPass, $confirmPass) {
    if ($currentPass === "") {
        return "Server Validation: Current password is required.";
    }
    if (!verifyAdminPasswordInDB($userid, $currentPass)) {
        return "Server Validation: Current password is incorrect!";
    }
    if (strlen($newPass) < 3) {
        return "Server Validation: New password must be at least 3 characters long.";
    }
    if ($newPass !== $confirmPass) {
        return "Server Validation: New password and confirm password do not match!";
    }
    return "";
}

// Fetch the shop settings row from MySQL (with sensible defaults as fallback)
function getShopSettings() {
    global $conn;

    $result = mysqli_query($conn, "SELECT * FROM shop_settings WHERE id = 1 LIMIT 1");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row;
    }

    return array(
        "shop_name" => "CoreDesk Computer Shop",
        "shop_email" => "support@coredesk.com",
        "shop_phone" => "+880 1700-000000",
        "shop_address" => "IDB Bhaban, Agargaon, Dhaka",
        "shop_currency" => "Tk",
        "shop_tax" => 5,
        "low_stock_limit" => 5,
        "warranty_period" => 12,
        "low_stock_alert_toggle" => 1,
        "auto_invoice_toggle" => 1
    );
}

// Update Shop Information in MySQL
function updateShopInfoInDB($name, $email, $phone, $address, $currency, $tax) {
    global $conn;

    $taxVal = floatval($tax);
    $sql = "UPDATE shop_settings 
            SET shop_name = ?, shop_email = ?, shop_phone = ?, shop_address = ?, shop_currency = ?, shop_tax = ? 
            WHERE id = 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssd", $name, $email, $phone, $address, $currency, $taxVal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Update Inventory & System Preferences in MySQL
function updatePreferencesInDB($lowStockLimit, $warrantyPeriod, $lowStockAlertToggle, $autoInvoiceToggle) {
    global $conn;

    $limitVal = intval($lowStockLimit);
    $warrantyVal = intval($warrantyPeriod);
    $alertVal = $lowStockAlertToggle ? 1 : 0;
    $invoiceVal = $autoInvoiceToggle ? 1 : 0;

    $sql = "UPDATE shop_settings 
            SET low_stock_limit = ?, warranty_period = ?, low_stock_alert_toggle = ?, auto_invoice_toggle = ? 
            WHERE id = 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiii", $limitVal, $warrantyVal, $alertVal, $invoiceVal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Verify admin's current password against the users table
function verifyAdminPasswordInDB($userid, $currentPass) {
    global $conn;

    $sql = "SELECT password FROM users WHERE userid = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $userid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        return false;
    }

    // Supports both password_hash() and plain-text seeded passwords
    return password_verify($currentPass, $row["password"]) || $currentPass === $row["password"];
}

// Update admin password in the users table
function updateAdminPasswordInDB($userid, $newPass) {
    global $conn;

    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE userid = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $hashed, $userid);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>