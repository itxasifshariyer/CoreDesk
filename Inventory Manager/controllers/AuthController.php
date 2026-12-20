<?php
require_once BASE_PATH . "/models/User.php";

class AuthController {
    public function login() {
        if (User::getCurrent()) {
            redirect_to("dashboard");
        }

        $error = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $role = $_POST["role"] ?? "";
            $user_id = trim($_POST["userid"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($role === "" || $user_id === "" || $password === "") {
                $error = "Please select a role and fill in all fields.";
            } elseif ($role !== "inventory") {
                $error = "This login is for Inventory Manager only.";
            } else {
                $user = User::authenticate($user_id, "Inventory Manager", $password);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $user["id"];
                    redirect_to("dashboard");
                } else {
                    $error = "Invalid User ID or Password.";
                }
            }
        }

        render_view("auth/login", ["error" => $error], "", "Login to CoreDesk", false);
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        redirect_to("login");
    }
}
