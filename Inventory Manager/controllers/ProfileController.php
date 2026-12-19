<?php
require_once BASE_PATH . "/models/User.php";

class ProfileController {
    public function index() {
        require_login();

        $current_user = User::getCurrent();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["fullName"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($name === "" || $email === "") {
                set_message("Please fill in your name and email.", "error");
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                set_message("Enter a valid email address.", "error");
            } else {
                if (User::updateProfile($current_user["id"], $name, $email)) {
                    set_message("Profile updated successfully.");
                } else {
                    set_message("Could not update profile.", "error");
                }
            }
            redirect_to("profile");
        }

        $current_user = User::getCurrent();

        render_view("profile/index", [
            "current_user" => $current_user
        ], "", "Inventory Manager Profile");
    }
}
