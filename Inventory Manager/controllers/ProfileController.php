<?php
require_once "models/ProfileModel.php";

checkLogin($conn);

$current_user = getLoggedInUser($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["fullName"]);
    $email = trim($_POST["email"]);

    if ($name == "" || $email == "") {
        setMessage("Please fill in your name and email.", "error");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage("Enter a valid email address.", "error");
    } else {
        if (saveProfileInfo($conn, $current_user["id"], $name, $email)) {
            $_SESSION["user_name"] = $name;
            setMessage("Profile updated successfully.");
        } else {
            setMessage("Could not update profile.", "error");
        }
    }
    goToPage("profile");
}

$current_user = getLoggedInUser($conn);

showHeader($conn, "", "Inventory Manager Profile");
require "views/profile.php";
showFooter();
?>
