<?php
require_once "common.php";
require_login();

$products = load_data("products");
$product_id = $_GET["id"] ?? $_POST["productId"] ?? "";
$product_index = -1;

foreach ($products as $index => $one_product) {
    if ($one_product["id"] === $product_id) {
        $product_index = $index;
        break;
    }
}

if ($product_index === -1) {
    set_message("Product not found.", "error");
    redirect_to("manage-products.php");
}

$product = $products[$product_index];
$categories = ["Graphics Card", "Processor", "RAM", "Storage", "Motherboard", "Power Supply", "Accessories"];
$suppliers = load_data("suppliers");
$errors = [];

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
    if ($quantity !== "" && !ctype_digit($quantity)) {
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
        $products[$product_index]["name"] = $name;
        $products[$product_index]["brand"] = $brand;
        $products[$product_index]["category"] = $category;
        $products[$product_index]["supplier"] = $supplier;
        $products[$product_index]["price"] = (float)$price;
        $products[$product_index]["quantity"] = (int)$quantity;
        $products[$product_index]["description"] = $description;

        if (save_data("products", $products)) {
            set_message("Product updated successfully.");
            redirect_to("manage-products.php");
        } else {
            $errors[] = "Could not update product.";
        }
    }

    $product = array_merge($product, [
        "name" => $name, "brand" => $brand, "category" => $category,
        "supplier" => $supplier, "price" => $price, "quantity" => $quantity,
        "description" => $description
    ]);
}
?>
<?php page_header("manage-products", "Edit Product"); ?>
<div class="page-heading">
    <h2>Edit Product</h2>
    <p>Update product details and stock information.</p>
</div>

<div class="box">
    <h3>Product Information</h3>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="edit-product.php">
        <input type="hidden" name="productId" value="<?php echo e($product["id"]); ?>">
        <label>Product ID:</label>
        <input value="<?php echo e($product["id"]); ?>" readonly>

        <div class="two-columns">
            <div>
                <label>Product Name:</label>
                <input name="productName" value="<?php echo e($product["name"]); ?>" required>
            </div>
            <div>
                <label>Brand:</label>
                <input name="brand" value="<?php echo e($product["brand"]); ?>" required>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Category:</label>
                <select name="category" required>
                    <?php foreach ($categories as $one_category): ?>
                        <option value="<?php echo e($one_category); ?>" <?php echo $product["category"] === $one_category ? "selected" : ""; ?>>
                            <?php echo e($one_category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Supplier:</label>
                <select name="supplier" required>
                    <?php foreach ($suppliers as $one_supplier): ?>
                        <option value="<?php echo e($one_supplier["name"]); ?>" <?php echo $product["supplier"] === $one_supplier["name"] ? "selected" : ""; ?>>
                            <?php echo e($one_supplier["name"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Price (Tk):</label>
                <input type="number" name="price" min="0.01" step="0.01" value="<?php echo e($product["price"]); ?>" required>
            </div>
            <div>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="0" step="1" value="<?php echo e($product["quantity"]); ?>" required>
            </div>
        </div>

        <label>Description:</label>
        <textarea name="description"><?php echo e($product["description"] ?? ""); ?></textarea>

        <div class="buttons">
            <button type="submit">Update Product</button>
            <a href="manage-products.php" class="outline-link">Cancel</a>
        </div>
    </form>
</div>
<?php page_footer(); ?>
