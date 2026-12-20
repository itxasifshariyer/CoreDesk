<?php
$page = isset($_GET["page"]) ? $_GET["page"] : "login";

switch ($page) {
case "login":
case "logout":
require "controllers/AuthController.php";
break;
case "dashboard":
require "controllers/AdminController.php";
break;
case "employees":
require "controllers/EmployeeController.php";
break;
case "customers":
require "controllers/CustomerController.php";
break;
case "products":
require "controllers/ProductController.php";
break;
case "sales":
require "controllers/SaleController.php";
break;
case "settings":
require "controllers/SettingsController.php";
break;
case "profile":
require "controllers/ProfileController.php";
break;
default:
require "controllers/AuthController.php";
break;
}
?>