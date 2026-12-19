<?php
require_once BASE_PATH . "/models/User.php";

class SettingsController {
    public function index() {
        require_login();

        $current_user = User::getCurrent();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_profile"])) {
            $name = trim($_POST["fullName"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($name === "" || $email === "") {
                set_message("Please fill in your name and email.", "error");
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                set_message("Enter a valid email address.", "error");
            } else {
                if (User::updateProfile($current_user["id"], $name, $email)) {
                    set_message("Profile information updated.");
                } else {
                    set_message("Could not update profile.", "error");
                }
            }
            redirect_to("settings");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
            $current_password = $_POST["currentPassword"] ?? "";
            $new_password = $_POST["newPassword"] ?? "";
            $confirm_password = $_POST["confirmPassword"] ?? "";

            if ($current_password === "" || $new_password === "" || $confirm_password === "") {
                set_message("Please fill in all password fields.", "error");
            } elseif (!password_verify($current_password, $current_user["password"])) {
                set_message("Current password is incorrect.", "error");
            } elseif (strlen($new_password) < 3) {
                set_message("New password must contain at least 3 characters.", "error");
            } elseif ($new_password !== $confirm_password) {
                set_message("New password and confirm password do not match.", "error");
            } else {
                if (User::changePassword($current_user["id"], $new_password)) {
                    set_message("Password changed successfully.");
                } else {
                    set_message("Could not change password.", "error");
                }
            }
            redirect_to("settings");
        }

        $current_user = User::getCurrent();

        render_view("settings/index", [
            "current_user" => $current_user
        ], "settings", "Inventory Manager Settings");
    }
}
