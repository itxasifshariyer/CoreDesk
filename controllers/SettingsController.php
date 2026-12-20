<?php
require_once "config/auth.php";
require_once "models/SettingsModel.php";
requireAdminLogin();

$shopPhpMsg = "";
$shopPhpSuccess = false;
$prefPhpMsg = "";
$prefPhpSuccess = false;
$secPhpMsg = "";
$secPhpSuccess = false;

// Load current settings from MySQL
$currentSettings = getShopSettings();

$shopNameVal = $currentSettings["shop_name"];
$shopEmailVal = $currentSettings["shop_email"];
$shopPhoneVal = $currentSettings["shop_phone"];
$shopAddressVal = $currentSettings["shop_address"];
$shopCurrencyVal = $currentSettings["shop_currency"];
$shopTaxVal = strval($currentSettings["shop_tax"]);

$lowStockLimitVal = strval($currentSettings["low_stock_limit"]);
$warrantyPeriodVal = strval($currentSettings["warranty_period"]);
$lowStockAlertChecked = intval($currentSettings["low_stock_alert_toggle"]) === 1;
$autoInvoiceChecked = intval($currentSettings["auto_invoice_toggle"]) === 1;

// Handle Shop Information Save
if (isset($_POST["save_shop_btn"])) {
    $shopNameVal = isset($_POST["shop_name"]) ? cleanInput($_POST["shop_name"]) : "";
    $shopEmailVal = isset($_POST["shop_email"]) ? cleanInput($_POST["shop_email"]) : "";
    $shopPhoneVal = isset($_POST["shop_phone"]) ? cleanInput($_POST["shop_phone"]) : "";
    $shopAddressVal = isset($_POST["shop_address"]) ? cleanInput($_POST["shop_address"]) : "";
    $shopCurrencyVal = isset($_POST["shop_currency"]) ? cleanInput($_POST["shop_currency"]) : "Tk";
    $shopTaxVal = isset($_POST["shop_tax"]) ? cleanInput($_POST["shop_tax"]) : "";

    $shopError = isValidShopSettings($shopNameVal, $shopEmailVal, $shopPhoneVal, $shopAddressVal, $shopTaxVal);
    if ($shopError !== "") {
        $shopPhpMsg = $shopError;
        $shopPhpSuccess = false;
    } else {
        if (updateShopInfoInDB($shopNameVal, $shopEmailVal, $shopPhoneVal, $shopAddressVal, $shopCurrencyVal, $shopTaxVal)) {
            $shopPhpMsg = "Shop information saved to database successfully!";
            $shopPhpSuccess = true;
        } else {
            $shopPhpMsg = "Database Error: Could not save shop information.";
            $shopPhpSuccess = false;
        }
    }
}

// Handle Inventory & System Preferences Save
if (isset($_POST["save_pref_btn"])) {
    $lowStockLimitVal = isset($_POST["low_stock_limit"]) ? cleanInput($_POST["low_stock_limit"]) : "";
    $warrantyPeriodVal = isset($_POST["warranty_period"]) ? cleanInput($_POST["warranty_period"]) : "";
    $lowStockAlertChecked = isset($_POST["low_stock_alert_toggle"]);
    $autoInvoiceChecked = isset($_POST["auto_invoice_toggle"]);

    $prefError = isValidPreferences($lowStockLimitVal, $warrantyPeriodVal);
    if ($prefError !== "") {
        $prefPhpMsg = $prefError;
        $prefPhpSuccess = false;
    } else {
        if (updatePreferencesInDB($lowStockLimitVal, $warrantyPeriodVal, $lowStockAlertChecked, $autoInvoiceChecked)) {
            $prefPhpMsg = "Inventory & system preferences saved to database successfully!";
            $prefPhpSuccess = true;
        } else {
            $prefPhpMsg = "Database Error: Could not save preferences.";
            $prefPhpSuccess = false;
        }
    }
}

// Handle Admin Password Update
if (isset($_POST["update_pass_btn"])) {
    $currentPass = isset($_POST["current_password"]) ? $_POST["current_password"] : "";
    $newPass = isset($_POST["new_password"]) ? $_POST["new_password"] : "";
    $confirmPass = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
    $adminUserId = $_SESSION["userid"];

    $secError = isValidPasswordUpdate($adminUserId, $currentPass, $newPass, $confirmPass);
    if ($secError !== "") {
        $secPhpMsg = $secError;
        $secPhpSuccess = false;
    } else {
        if (updateAdminPasswordInDB($adminUserId, $newPass)) {
            $secPhpMsg = "Admin password updated in database successfully!";
            $secPhpSuccess = true;
        } else {
            $secPhpMsg = "Database Error: Could not update password.";
            $secPhpSuccess = false;
        }
    }
}

require "views/admin/settings.view.php";
?>