<?php
require_once "common.php";
require_login();

$products = load_data("products");
$settings = load_data("settings");
$limit = (int)($settings["low_stock_limit"] ?? 5);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_limit = trim($_POST["limit"] ?? "");
    if ($new_limit === "" || !ctype_digit($new_limit)) {
        set_message("Enter a valid stock alert number.", "error");
    } else {
        $settings["low_stock_limit"] = (int)$new_limit;
        if (save_data("settings", $settings)) {
            set_message("Stock alert limit updated successfully.");
        } else {
            set_message("Could not save the stock alert limit.", "error");
        }
    }
    redirect_to("low-stock.php");
}

$low_products = [];
$out_count = 0;
foreach ($products as $product) {
    if ((int)$product["quantity"] <= $limit) {
        $low_products[] = $product;
        if ((int)$product["quantity"] === 0) {
            $out_count++;
        }
    }
}
?>
<?php page_header("low-stock", "Low Stock Products"); ?>
<div class="page-heading">
    <h2>Low Stock Products</h2>
    <p>Products with <?php echo $limit; ?> or fewer remaining units.</p>
</div>

<table class="summary">
    <tr>
        <td><strong>Low Stock Alert Limit</strong><span><?php echo $limit; ?> Units</span></td>
        <td><strong>Low Stock</strong><span class="low"><?php echo count($low_products) - $out_count; ?> Products</span></td>
        <td><strong>Out of Stock</strong><span class="low"><?php echo $out_count; ?> Products</span></td>
    </tr>
</table>

<div class="content-card">
    <div class="table-area">
        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Remaining Stock</th>
                <th>Status</th>
            </tr>
            <?php if (count($low_products) > 0): ?>
                <?php foreach ($low_products as $product): ?>
                    <?php $status = product_status($product["quantity"], $limit); ?>
                    <tr>
                        <td><?php echo e($product["id"]); ?></td>
                        <td><?php echo e($product["name"]); ?></td>
                        <td><?php echo e($product["category"]); ?></td>
                        <td><?php echo (int)$product["quantity"]; ?></td>
                        <td class="low"><?php echo e($status); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No low stock products.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="box">
    <h3>Stock Alert Setting</h3>
    <form method="post" action="low-stock.php">
        <label>Low Stock Threshold:</label>
        <input type="number" name="limit" value="<?php echo $limit; ?>" min="0" step="1" required>
        <div class="buttons">
            <button type="submit">Save Threshold</button>
        </div>
    </form>
</div>
<?php page_footer(); ?>
