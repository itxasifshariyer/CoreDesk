<?php
require_once "common.php";
require_login();

$suppliers = load_data("suppliers");
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_supplier"])) {
    $name = trim($_POST["name"] ?? "");
    $person = trim($_POST["person"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($name === "" || $person === "" || $phone === "" || $email === "" || $address === "") {
        $errors[] = "Please fill in all supplier fields.";
    }
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($phone !== "" && !preg_match('/^01[0-9]{9}$/', $phone)) {
        $errors[] = "Enter a valid 11-digit Bangladesh phone number.";
    }

    if (count($errors) === 0) {
        $suppliers[] = [
            "id" => next_id($suppliers, "SUP"),
            "name" => $name,
            "person" => $person,
            "phone" => $phone,
            "email" => $email,
            "address" => $address
        ];

        if (save_data("suppliers", $suppliers)) {
            set_message("Supplier added successfully.");
            redirect_to("suppliers.php");
        } else {
            $errors[] = "Could not save supplier.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $delete_id = $_POST["delete_id"];
    $new_suppliers = [];
    foreach ($suppliers as $supplier) {
        if ($supplier["id"] !== $delete_id) {
            $new_suppliers[] = $supplier;
        }
    }
    save_data("suppliers", $new_suppliers);
    set_message("Supplier deleted successfully.");
    redirect_to("suppliers.php");
}
?>
<?php page_header("suppliers", "Supplier Management"); ?>
<div class="page-heading">
    <h2>Supplier Management</h2>
    <p>Manage supplier contact information.</p>
</div>

<div class="box">
    <h3>Add New Supplier</h3>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="suppliers.php">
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
                    <td><?php echo e($supplier["id"]); ?></td>
                    <td><?php echo e($supplier["name"]); ?></td>
                    <td><?php echo e($supplier["person"]); ?></td>
                    <td><?php echo e($supplier["phone"]); ?></td>
                    <td><?php echo e($supplier["email"]); ?></td>
                    <td>
                        <form method="post" action="suppliers.php" onsubmit="return confirm('Delete this supplier?');">
                            <input type="hidden" name="delete_id" value="<?php echo e($supplier["id"]); ?>">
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
<?php page_footer(); ?>
