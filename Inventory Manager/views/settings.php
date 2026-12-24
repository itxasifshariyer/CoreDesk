<div class="page-heading">
    <h2>Inventory Manager Settings</h2>
    <p>Manage profile information and account security.</p>
</div>

<div class="box">
    <h3>Profile Information</h3>
    <form method="post" action="<?php echo pageLink('settings'); ?>">
        <label>Inventory Manager ID:</label>
        <input type="text" name="newUserId" value="<?php echo show($current_user["id"]); ?>" required>

        <div class="two-columns">
            <div>
                <label>Full Name:</label>
                <input type="text" name="fullName" value="<?php echo show($current_user["name"]); ?>" required>
            </div>
            <div>
                <label>Email Address:</label>
                <input type="email" name="email" value="<?php echo show($current_user["email"]); ?>" required>
            </div>
        </div>
        <div class="buttons">
            <button type="submit" name="save_profile">Save Profile</button>
        </div>
    </form>
</div>

<div class="box">
    <h3>Account Security</h3>
    <form method="post" action="<?php echo pageLink('settings'); ?>">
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
