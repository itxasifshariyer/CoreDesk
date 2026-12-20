<?php
require_once BASE_PATH . "/models/UserModel.php";

class AuthController {
    public function login() {
        if (User::getCurrent()) {
            redirect_to("dashboard");
        }

        $error = "";
        $remembered_id = $_COOKIE["remembered_user_id"] ?? "";
        $is_remembered = $remembered_id !== "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $role = $_POST["role"] ?? "";
            $user_id = trim($_POST["userid"] ?? "");
            $password = $_POST["password"] ?? "";
            $remember = isset($_POST["remember_me"]);

            if ($role === "" || $user_id === "" || $password === "") {
                $error = "Please select a role and fill in all fields.";
            } elseif ($role !== "inventory") {
                $error = "This login is for Inventory Manager only.";
            } else {
                $user = User::authenticate($user_id, "Inventory Manager", $password);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["name"];
                    $_SESSION["user_role"] = $user["role"];

                    if ($remember) {
                        set_app_cookie("remembered_user_id", $user["id"], 7);
                    } else {
                        clear_app_cookie("remembered_user_id");
                    }

                    set_app_cookie("last_login_time", date("Y-m-d H:i:s"), 7);
                    redirect_to("dashboard");
                } else {
                    $error = "Invalid User ID or Password.";
                }
            }

            $remembered_id = $user_id;
            $is_remembered = $remember;
        }

        render_view("login", [
            "error" => $error,
            "remembered_id" => $remembered_id,
            "is_remembered" => $is_remembered
        ], "", "Login to CoreDesk", false);
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        redirect_to("login");
    }
}
