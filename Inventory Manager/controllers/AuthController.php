<?php
require_once "models/UserModel.php";

// Logout
if (isset($_GET["page"]) && $_GET["page"] == "logout") {
    $_SESSION = [];
    session_destroy();
    goToPage("login");
}

// Already logged in
if (getLoggedInUser($conn) != null) {
    goToPage("dashboard");
}

$phpError = "";
$selectedRole = "admin";
$enteredId = "";

// Handle Login (matches Asif's login flow)
if (isset($_POST["login_btn"])) {
    $selectedRole = isset($_POST["role"]) ? trim($_POST["role"]) : "admin";
    $enteredId = isset($_POST["userid"]) ? trim($_POST["userid"]) : "";
    $enteredPassword = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($enteredId == "" && $enteredPassword == "") {
        $phpError = "Please enter both User ID and Password.";
    } elseif ($enteredId == "") {
        $phpError = "User ID cannot be empty.";
    } elseif ($enteredPassword == "") {
        $phpError = "Password cannot be empty.";
    } elseif ($selectedRole != "inventory") {
        $phpError = "This login is for Inventory Manager only.";
    } else {
        $user = findUserForLogin($conn, $enteredId, "Inventory Manager", $enteredPassword);

        if ($user == null) {
            $phpError = "User ID or Password does not match!";
        } else {
            $_SESSION["logged_in"] = true;
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];

            goToPage("dashboard");
        }
    }
}

require "views/login.php";
?>
