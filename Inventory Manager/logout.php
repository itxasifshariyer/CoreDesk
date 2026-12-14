<?php
require_once "common.php";
$_SESSION = [];
session_destroy();
redirect_to("login.php");
?>
