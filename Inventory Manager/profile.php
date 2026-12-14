<?php
require_once "common.php";
require_login();

$users = load_data("users");
$current_user = get_current_user_data();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
            set_message("Profile updated successfully.");
        } else {
            set_message("Could not update profile.", "error");
        }
    }
    redirect_to("profile.php");
}

$current_user = get_current_user_data();
?>
<?php page_header("", "Inventory Manager Profile"); ?>
<div class="page-heading">
    <h2>Inventory Manager Profile</h2>
    <p>View and update your inventory manager account details.</p>
</div>

<div class="content-card profile-card">
    <div class="profile-top">
        <div class="big-avatar"><img src="pics/user-face.png" alt="Profile"></div>
        <div>
            <h3><?php echo e($current_user["name"]); ?></h3>
            <p>Inventory Manager • ID: <?php echo e($current_user["id"]); ?></p>
        </div>
        <span class="active-label">Active</span>
    </div>

    <div class="box">
        <h3>Personal &amp; Account Information</h3>
        <form method="post" action="profile.php">
            <div class="two-columns">
                <div>
                    <label>Inventory Manager ID:</label>
                    <input value="<?php echo e($current_user["id"]); ?>" readonly>
                </div>
                <div>
                    <label>Full Name:</label>
                    <input type="text" name="fullName" value="<?php echo e($current_user["name"]); ?>" required>
                </div>
            </div>
            <div class="two-columns">
                <div>
                    <label>Role:</label>
                    <input value="Inventory Manager" readonly>
                </div>
                <div>
                    <label>Email Address:</label>
                    <input type="email" name="email" value="<?php echo e($current_user["email"]); ?>" required>
                </div>
            </div>
            <div class="buttons">
                <button type="submit">Save Profile</button>
                <a href="settings.php" class="outline-link">Change Password</a>
            </div>
        </form>
    </div>
    <a href="dashboard.php" class="outline-link">← Back to Dashboard</a>
</div>
<?php page_footer(); ?>
