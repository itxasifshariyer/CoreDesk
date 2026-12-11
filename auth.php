<?php
if (session_status() === PHP_SESSION_NONE) {
session_start();
}

// Dummy user records matching login.js
$phpUsers = array(
"admin" => array(
"id" => "ADM101",
"password" => "123",
"name" => "Asif Shariyer",
"redirect" => "admin/admin.dashboard.php"
),
"customer" => array(
"id" => "CUST101",
"password" => "123",
"name" => "Arif Hossain",
"redirect" => "customer.dashboard.html"
),
"salesperson" => array(
"id" => "SALES101",
"password" => "123",
"name" => "Nusrat Jahan",
"redirect" => "Sales-dashboard.html"
),
"inventory" => array(
"id" => "INV101",
"password" => "123",
"name" => "Tanvir Hasan",
"redirect" => "inventory.dashboard.html"
)
);

// Sanitize input safely
function cleanInput($data) {
$data = trim($data);
$data = stripslashes($data);
$data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
return $data;
}

// Check if role and user ID exist and follow valid format
function isValidUser($role, $userId, $usersList) {
if (!isset($usersList[$role])) {
return false;
}
if ($userId === "" || strlen($userId) < 4) {
return false;
}
return true;
}

// Check if User ID and Password match the selected role
function credentialsMatch($role, $userId, $password, $usersList) {
if (!isValidUser($role, $userId, $usersList)) {
return false;
}
if ($usersList[$role]["id"] === $userId && $usersList[$role]["password"] === $password) {
return true;
}
return false;
}

// Protect admin pages from direct URL access without login
function requireAdminLogin() {
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["role"] !== "admin") {
header("Location: ../login.php");
exit();
}
}
?>