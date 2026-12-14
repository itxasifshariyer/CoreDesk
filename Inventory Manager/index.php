<?php
require_once "common.php";

if (get_current_user_data()) {
    redirect_to("dashboard.php");
}

redirect_to("login.php");
?>
