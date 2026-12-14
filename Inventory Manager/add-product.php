<?php
require_once "common.php";
require_login();

$errors = [];
$name = "";
$brand = "";
$category = "";
$supplier = "";
$price = "";
$quantity = "";
$description = "";

$categories = ["Graphics Card", "Processor", "RAM", "Storage", "Motherboard", "Power Supply", "Accessories"];
$suppliers = load_data("suppliers");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["productName"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $supplier = trim($_POST["supplier"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $quantity = trim($_POST["quantity"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || $brand === "" || $category === "" || $supplier === "" || $price === "" || $quantity === "") {
        $errors[] = "Please fill in all required fields.";
    }
    if ($price !== "" && (!is_numeric($price) || (float)$price <= 0)) {
        $errors[] = "Price must be greater than 0.";
    }
    if ($quantity !== "" && (!ctype_digit($quantity))) {
        $errors[] = "Enter a valid stock quantity.";
    }

    $supplier_found = false;
    foreach ($suppliers as $one_supplier) {
        if ($one_supplier["name"] === $supplier) {
            $supplier_found = true;
        }
    }
    if (!$supplier_found) {
        $errors[] = "Please select a valid supplier.";
    }

    if (count($errors) === 0) {
        $products = load_data("products");
        $products[] = [
            "id" => next_id($products, "PRD"),
            "name" => $name,
            "brand" => $brand,
            "category" => $category,
            "supplier" => $supplier,
            "price" => (float)$price,
            "quantity" => (int)$quantity,
            "description" => $description
        ];

        if (save_data("products", $products)) {
            set_message("Product added successfully.");
            redirect_to("manage-products.php");
        } else {
            $errors[] = "Could not save product. Check the data folder permission.";
        }
    }
}
?>
<?php page_header("add-product", "Add Product"); ?>
<div class="page-heading">
    <h2>Add New Product</h2>
    <p>Enter product details to add a new item to inventory.</p>
</div>

<div class="box">
    <h3>Product Information</h3>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="add-product.php">
        <div class="two-columns">
            <div>
                <label>Product Name:</label>
                <input type="text" name="productName" value="<?php echo e($name); ?>" required>
            </div>
            <div>
                <label>Brand:</label>
                <input type="text" name="brand" value="<?php echo e($brand); ?>" required>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Category:</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $one_category): ?>
                        <option value="<?php echo e($one_category); ?>" <?php echo $category === $one_category ? "selected" : ""; ?>>
                            <?php echo e($one_category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Supplier:</label>
                <select name="supplier" required>
                    <option value="">Select Supplier</option>
                    <?php foreach ($suppliers as $one_supplier): ?>
                        <option value="<?php echo e($one_supplier["name"]); ?>" <?php echo $supplier === $one_supplier["name"] ? "selected" : ""; ?>>
                            <?php echo e($one_supplier["name"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Price (Tk):</label>
                <input type="number" name="price" min="0.01" step="0.01" value="<?php echo e($price); ?>" required>
            </div>
            <div>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="0" step="1" value="<?php echo e($quantity); ?>" required>
            </div>
        </div>

        <label>Description:</label>
        <textarea name="description"><?php echo e($description); ?></textarea>

        <div class="buttons">
            <button type="submit">Add Product</button>
            <a href="manage-products.php" class="outline-link">Cancel</a>
        </div>
    </form>
</div>
<?php page_footer(); ?>
