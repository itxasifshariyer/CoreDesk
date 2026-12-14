<?php
require_once "common.php";

if (get_current_user_data()) {
    redirect_to("dashboard.php");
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
        $users = load_data("users");
        $login_success = false;

        foreach ($users as $user) {
            if (
                strtoupper($user["id"]) === strtoupper($user_id) &&
                $user["role"] === $role &&
                password_verify($password, $user["password"])
            ) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $login_success = true;
                break;
            }
        }

        if ($login_success) {
            redirect_to("dashboard.php");
        } else {
            $error = "Invalid User ID or Password.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to CoreDesk</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-card">
        <h2>Login to CoreDesk</h2>
        <div class="image-placeholder">
            <img src="pics/coredesk-banner.png" alt="CoreDesk Banner">
        </div>

        <?php if ($error !== ""): ?>
            <p class="error"><?php echo e($error); ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="input-group">
                <label for="role">Select Role:</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="customer">Customer</option>
                    <option value="salesperson">Salesperson</option>
                    <option value="inventory">Inventory Manager</option>
                </select>
            </div>

            <div class="input-group">
                <label for="userid">User ID:</label>
                <input type="text" id="userid" name="userid" placeholder="Enter user ID" required>
            </div>

            <div class="input-group">
                <label for="password">Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁</span>
                </div>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

    <script>
    function togglePassword() {
        var password = document.getElementById("password");
        if (password.type == "password") {
            password.type = "text";
        } else {
            password.type = "password";
        }
    }
    </script>
</body>
</html>
