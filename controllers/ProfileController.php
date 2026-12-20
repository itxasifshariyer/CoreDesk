<?php
require_once "config/auth.php";
require_once "models/ProfileModel.php";
requireAdminLogin();

$profilePhpMsg = "";
$profilePhpSuccess = false;

$profAdminId = $_SESSION["userid"];
$profileData = getAdminProfile($profAdminId);

$profFullName = $profileData["username"];
$profRole = $profileData["role"] === "admin" ? "System Administrator" : $profileData["role"];
$profEmail = $profileData["email"];
$profPhone = $profileData["phone"];
$profBranch = $profileData["branch"];
$profJoined = $profileData["joined_date"];
$profStatus = $profileData["status"];

if (isset($_POST["save_profile_btn"])) {
    $profFullName = isset($_POST["prof_full_name"]) ? cleanInput($_POST["prof_full_name"]) : "";
    $profEmail = isset($_POST["prof_email"]) ? cleanInput($_POST["prof_email"]) : "";
    $profPhone = isset($_POST["prof_phone"]) ? cleanInput($_POST["prof_phone"]) : "";
    $profBranch = isset($_POST["prof_branch"]) ? cleanInput($_POST["prof_branch"]) : "Management - Agargaon Branch";

    $validationError = isValidProfile($profFullName, $profEmail, $profPhone, $profBranch);

    if ($validationError !== "") {
        $profilePhpMsg = $validationError;
        $profilePhpSuccess = false;
    } else {
        if (updateAdminProfileInDB($profAdminId, $profFullName, $profEmail, $profPhone, $profBranch)) {
            $_SESSION["username"] = $profFullName;
            $profilePhpMsg = "Admin profile updated in database successfully!";
            $profilePhpSuccess = true;
        } else {
            $profilePhpMsg = "Database Error: Could not update admin profile.";
            $profilePhpSuccess = false;
        }
    }
}

require "views/admin/profile.view.php";
?>