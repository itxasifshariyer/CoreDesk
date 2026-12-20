<?php
require_once "models/UserModel.php";

checkLogin($conn);

$current_user = getLoggedInUser($conn);

// Save profile info
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_profile"])) {
    $name = trim($_POST["fullName"]);
    $email = trim($_POST["email"]);

    if ($name == "" || $email == "") {
        setMessage("Please fill in your name and email.", "error");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage("Enter a valid email address.", "error");
    } else {
        if (updateUserProfile($conn, $current_user["id"], $name, $email)) {
            $_SESSION["user_name"] = $name;
            setMessage("Profile information updated.");
        } else {
            setMessage("Could not update profile.", "error");
        }
    }
    goToPage("settings");
}

// Change password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
    $current_password = $_POST["currentPassword"];
    $new_password = $_POST["newPassword"];
    $confirm_password = $_POST["confirmPassword"];

    if ($current_password == "" || $new_password == "" || $confirm_password == "") {
        setMessage("Please fill in all password fields.", "error");
    } elseif (!password_verify($current_password, $current_user["password"])) {
        setMessage("Current password is incorrect.", "error");
    } elseif (strlen($new_password) < 3) {
        setMessage("New password must contain at least 3 characters.", "error");
    } elseif ($new_password != $confirm_password) {
        setMessage("New password and confirm password do not match.", "error");
    } else {
        if (changeUserPassword($conn, $current_user["id"], $new_password)) {
            setMessage("Password changed successfully.");
        } else {
            setMessage("Could not change password.", "error");
        }
    }
    goToPage("settings");
}

$current_user = getLoggedInUser($conn);

showHeader($conn, "settings", "Inventory Manager Settings");
require "views/settings.php";
showFooter();
?>
