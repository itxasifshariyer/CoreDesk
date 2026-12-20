<?php
require_once "config/auth.php";
require_once "models/UserModel.php";

$page = isset($_GET["page"]) ? $_GET["page"] : "login";

// Handle Logout
if ($page === "logout") {
    session_unset();
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}

// Handle Login
$phpError = "";
$selectedRole = "admin";
$enteredId = "";

if (isset($_POST["login_btn"])) {
    $selectedRole = isset($_POST["role"]) ? cleanInput($_POST["role"]) : "admin";
    $enteredId = isset($_POST["userid"]) ? cleanInput($_POST["userid"]) : "";
    $enteredPassword = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($enteredId === "" && $enteredPassword === "") {
        $phpError = "Please enter both User ID and Password.";
    } elseif ($enteredId === "") {
        $phpError = "User ID cannot be empty.";
    } elseif ($enteredPassword === "") {
        $phpError = "Password cannot be empty.";
    } elseif (!isValidUser($selectedRole, $enteredId)) {
        $phpError = "Invalid role or User ID format.";
    } else {
        $matchedUser = credentialsMatch($selectedRole, $enteredId, $enteredPassword);
        if (!$matchedUser) {
            $phpError = "User ID or Password does not match!";
        } else {
            $_SESSION["logged_in"] = true;
            $_SESSION["role"] = $matchedUser["role"];
            $_SESSION["userid"] = $matchedUser["id"];
            $_SESSION["username"] = $matchedUser["name"];

            header("Location: " . $matchedUser["redirect"]);
            exit();
        }
    }
}

require "views/login.view.php";
?>