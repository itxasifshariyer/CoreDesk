<div class="page-heading">
    <h2>Supplier Management</h2>
    <p>Manage supplier contact information.</p>
</div>

<div class="box">
    <h3>Add New Supplier</h3>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo show($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="<?php echo pageLink('suppliers'); ?>">
        <div class="two-columns">
            <div>
                <label>Supplier Name:</label>
                <input type="text" name="name" required>
            </div>
            <div>
                <label>Contact Person:</label>
                <input type="text" name="person" required>
            </div>
        </div>
        <div class="two-columns">
            <div>
                <label>Phone:</label>
                <input type="text" name="phone" placeholder="017XXXXXXXX" required>
            </div>
            <div>
                <label>Email:</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>
        </div>
        <label>Address:</label>
        <input type="text" name="address" required>
        <div class="buttons">
            <button type="submit" name="add_supplier">Add Supplier</button>
            <button class="secondary" type="reset">Reset</button>
        </div>
    </form>
</div>

<div class="content-card">
    <h3>Supplier List</h3>
    <div class="table-area">
        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Supplier Name</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php foreach ($suppliers as $supplier): ?>
                <tr>
                    <td><?php echo show($supplier["id"]); ?></td>
                    <td><?php echo show($supplier["name"]); ?></td>
                    <td><?php echo show($supplier["person"]); ?></td>
                    <td><?php echo show($supplier["phone"]); ?></td>
                    <td><?php echo show($supplier["email"]); ?></td>
                    <td>
                        <form method="post" action="<?php echo pageLink('suppliers'); ?>" onsubmit="return confirmDeletshow('Delete this supplier?');">
                            <input type="hidden" name="delete_id" value="<?php echo show($supplier["id"]); ?>">
                            <button type="submit" class="danger small">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($suppliers) === 0): ?>
                <tr><td colspan="6">No suppliers added yet.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
