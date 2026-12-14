<?php
require_once "common.php";
require_login();

$products = load_data("products");
$settings = load_data("settings");
$limit = (int)($settings["low_stock_limit"] ?? 5);

$search = trim($_GET["search"] ?? "");
$category_filter = trim($_GET["category"] ?? "");
$categories = ["Graphics Card", "Processor", "RAM", "Storage", "Motherboard", "Power Supply", "Accessories"];

$total_stock = 0;
$low_count = 0;
foreach ($products as $product) {
    $total_stock += (int)$product["quantity"];
    if ((int)$product["quantity"] <= $limit) {
        $low_count++;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $delete_id = $_POST["delete_id"];
    $new_products = [];
    foreach ($products as $product) {
        if ($product["id"] !== $delete_id) {
            $new_products[] = $product;
        }
    }
    save_data("products", $new_products);
    set_message("Product deleted successfully.");
    redirect_to("manage-products.php");
}

$filtered_products = [];
foreach ($products as $product) {
    $matches_search = $search === "" ||
        stripos($product["id"], $search) !== false ||
        stripos($product["name"], $search) !== false ||
        stripos($product["brand"], $search) !== false;

    $matches_category = $category_filter === "" || $product["category"] === $category_filter;

    if ($matches_search && $matches_category) {
        $filtered_products[] = $product;
    }
}
?>
<?php page_header("manage-products", "Manage Products"); ?>
<div class="page-heading">
    <h2>Manage Products</h2>
    <p>View, search, edit, and remove inventory products.</p>
</div>

<table class="summary">
    <tr>
        <td><strong>Products</strong><span><?php echo count($products); ?> Items</span></td>
        <td><strong>Total Stock</strong><span><?php echo $total_stock; ?> Units</span></td>
        <td><strong>Low Stock</strong><span class="low"><?php echo $low_count; ?> Alerts</span></td>
    </tr>
</table>

<div class="content-card">
    <div class="card-title-row">
        <h3>Product List</h3>
        <a href="add-product.php" class="outline-link">+ Add New Product</a>
    </div>

    <form method="get" action="manage-products.php" class="search-row">
        <input type="text" name="search" placeholder="Search by ID, product name or brand..." value="<?php echo e($search); ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $one_category): ?>
                <option value="<?php echo e($one_category); ?>" <?php echo $category_filter === $one_category ? "selected" : ""; ?>>
                    <?php echo e($one_category); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
        <a href="manage-products.php" class="outline-link">Reset</a>
    </form>

    <div class="table-area">
        <table class="data-table">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (count($filtered_products) > 0): ?>
                <?php foreach ($filtered_products as $product): ?>
                    <?php $status = product_status($product["quantity"], $limit); ?>
                    <tr>
                        <td><?php echo e($product["id"]); ?></td>
                        <td><?php echo e($product["name"]); ?></td>
                        <td><?php echo e($product["brand"]); ?></td>
                        <td><?php echo e($product["category"]); ?></td>
                        <td>Tk <?php echo number_format((float)$product["price"], 2); ?></td>
                        <td><?php echo (int)$product["quantity"]; ?></td>
                        <td class="<?php echo $status === "In Stock" ? "good" : "low"; ?>"><?php echo e($status); ?></td>
                        <td>
                            <a class="outline-link" href="edit-product.php?id=<?php echo urlencode($product["id"]); ?>">Edit</a>
                            <form method="post" action="manage-products.php" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="delete_id" value="<?php echo e($product["id"]); ?>">
                                <button type="submit" class="danger small">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">No products found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php page_footer(); ?>
