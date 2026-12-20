<?php
if (session_status() === PHP_SESSION_NONE) {
session_start();
}

// Sanitize input safely (escape with htmlspecialchars when echoing in HTML)
function cleanInput($data) {
$data = trim($data);
$data = stripslashes($data);
return $data;
}

// Protect admin pages from direct URL access without login
function requireAdminLogin() {
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true || $_SESSION["role"] !== "admin") {
header("Location: index.php?page=login");
exit();
}
}
?>