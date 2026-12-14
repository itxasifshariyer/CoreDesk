<?php
require_once "common.php";
require_login();

$users = load_data("users");
$current_user = get_current_user_data();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_profile"])) {
    $name = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name === "" || $email === "") {
        set_message("Please fill in your name and email.", "error");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_message("Enter a valid email address.", "error");
    } else {
        foreach ($users as $index => $user) {
            if ($user["id"] === $current_user["id"]) {
                $users[$index]["name"] = $name;
                $users[$index]["email"] = $email;
                break;
            }
        }
        if (save_data("users", $users)) {
            set_message("Profile information updated.");
        } else {
            set_message("Could not update profile.", "error");
        }
    }
    redirect_to("settings.php");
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
        foreach ($users as $index => $user) {
            if ($user["id"] === $current_user["id"]) {
                $users[$index]["password"] = password_hash($new_password, PASSWORD_DEFAULT);
                break;
            }
        }
        if (save_data("users", $users)) {
            set_message("Password changed successfully.");
        } else {
            set_message("Could not change password.", "error");
        }
    }
    redirect_to("settings.php");
}

$current_user = get_current_user_data();
?>
<?php page_header("settings", "Inventory Manager Settings"); ?>
<div class="page-heading">
    <h2>Inventory Manager Settings</h2>
    <p>Manage profile information and account security.</p>
</div>

<div class="box">
    <h3>Profile Information</h3>
    <form method="post" action="settings.php">
        <label>Inventory Manager ID:</label>
        <input value="<?php echo e($current_user["id"]); ?>" readonly>

        <div class="two-columns">
            <div>
                <label>Full Name:</label>
                <input type="text" name="fullName" value="<?php echo e($current_user["name"]); ?>" required>
            </div>
            <div>
                <label>Email Address:</label>
                <input type="email" name="email" value="<?php echo e($current_user["email"]); ?>" required>
            </div>
        </div>
        <div class="buttons">
            <button type="submit" name="save_profile">Save Profile</button>
        </div>
    </form>
</div>

<div class="box">
    <h3>Account Security</h3>
    <form method="post" action="settings.php">
        <label>Current Password:</label>
        <input type="password" name="currentPassword" required>

        <div class="two-columns">
            <div>
                <label>New Password:</label>
                <input type="password" name="newPassword" required>
            </div>
            <div>
                <label>Confirm New Password:</label>
                <input type="password" name="confirmPassword" required>
            </div>
        </div>
        <div class="buttons">
            <button type="submit" name="change_password">Update Password</button>
        </div>
    </form>
</div>
<?php page_footer(); ?>
