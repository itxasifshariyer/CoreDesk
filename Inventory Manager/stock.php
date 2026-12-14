<?php
require_once "common.php";
require_login();

$products = load_data("products");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = $_POST["product_id"] ?? "";
    $quantity = trim($_POST["quantity"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $found = false;

    if ($quantity === "" || !ctype_digit($quantity)) {
        set_message("Enter a valid stock quantity.", "error");
        redirect_to("stock.php");
    }

    if ($price === "" || !is_numeric($price) || (float)$price <= 0) {
        set_message("Price must be greater than 0.", "error");
        redirect_to("stock.php");
    }

    foreach ($products as $index => $product) {
        if ($product["id"] === $product_id) {
            $products[$index]["quantity"] = (int)$quantity;
            $products[$index]["price"] = (float)$price;
            $found = true;
            break;
        }
    }

    if ($found && save_data("products", $products)) {
        set_message("Stock and price updated successfully.");
    } else {
        set_message("Product not found or could not be updated.", "error");
    }
    redirect_to("stock.php");
}
?>
<?php page_header("stock", "Stock Management"); ?>
<div class="page-heading">
    <h2>Stock Management</h2>
    <p>Check and update product quantity and price.</p>
</div>

<div class="content-card">
    <div class="table-area">
        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Stock Quantity</th>
                <th>Price (Tk)</th>
                <th>Action</th>
            </tr>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo e($product["id"]); ?></td>
                    <td><?php echo e($product["name"]); ?></td>
                    <td>
                        <form method="post" action="stock.php" id="stock-<?php echo e($product["id"]); ?>">
                            <input type="number" name="quantity" value="<?php echo (int)$product["quantity"]; ?>" min="0" step="1" class="stock-input" required>
                            <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">
                        </form>
                    </td>
                    <td><input form="stock-<?php echo e($product["id"]); ?>" type="number" name="price" value="<?php echo e($product["price"]); ?>" min="0.01" step="0.01" class="stock-input" required></td>
                    <td><button form="stock-<?php echo e($product["id"]); ?>" class="small" type="submit">Update</button></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>
