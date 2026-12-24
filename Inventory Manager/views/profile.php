<div class="page-heading">
    <h2>Inventory Manager Profile</h2>
    <p>View and update your inventory manager account details.</p>
</div>

<div class="content-card profile-card">
    <div class="profile-top">
        <div class="big-avatar"><img src="Assets/user-face.png" alt="Profile"></div>
        <div>
            <h3><?php echo show($current_user["name"]); ?></h3>
            <p>Inventory Manager • ID: <?php echo show($current_user["id"]); ?></p>
        </div>
        <span class="active-label">Active</span>
    </div>

    <div class="box">
        <h3>Personal &amp; Account Information</h3>
        <form method="post" action="<?php echo pageLink('profile'); ?>">
            <div class="two-columns">
                <div>
                    <label>Inventory Manager ID:</label>
                    <input value="<?php echo show($current_user["id"]); ?>" readonly>
                </div>
                <div>
                    <label>Full Name:</label>
                    <input type="text" name="fullName" value="<?php echo show($current_user["name"]); ?>" required>
                </div>
            </div>
            <div class="two-columns">
                <div>
                    <label>Role:</label>
                    <input value="Inventory Manager" readonly>
                </div>
                <div>
                    <label>Email Address:</label>
                    <input type="email" name="email" value="<?php echo show($current_user["email"]); ?>" required>
                </div>
            </div>
            <div class="buttons">
                <button type="submit">Save Profile</button>
                <a href="<?php echo pageLink('settings'); ?>" class="outline-link">Change Password</a>
            </div>
        </form>
    </div>
    <a href="<?php echo pageLink('dashboard'); ?>" class="outline-link">← Back to Dashboard</a>
</div>
