<div class="page-heading">
    <h2>Inventory Dashboard</h2>
    <p>Overview of products, stock levels, and suppliers.</p>
</div>

<table class="summary">
    <tr>
        <td><strong>Total Products</strong><span><?php echo (int)$total_products; ?> Items</span></td>
        <td><strong>Total Stock</strong><span><?php echo (int)$total_stock; ?> Units</span></td>
        <td><strong>Low / Out of Stock</strong><span class="low"><?php echo count($low_products); ?> Alerts</span></td>
    </tr>
</table>

<table class="summary">
    <tr>
        <td><strong>Suppliers</strong><span><?php echo (int)$supplier_count; ?></span></td>
        <td><strong>Out of Stock</strong><span class="low"><?php echo (int)$out_products; ?> Products</span></td>
        <td><strong>Stock Alert Limit</strong><span><?php echo (int)$limit; ?> Units</span></td>
    </tr>
</table>

<div class="content-card">
    <div class="card-title-row">
        <h3>Low Stock Products</h3>
        <a href="<?php echo pageLink('lowstock'); ?>" class="outline-link">View All</a>
    </div>
    <div class="table-area">
        <table class="data-table">
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Stock</th>
            </tr>
            <?php if (count($low_products) > 0): ?>
                <?php foreach ($low_products as $product): ?>
                    <tr>
                        <td><?php echo show($product["id"]); ?></td>
                        <td><?php echo show($product["name"]); ?></td>
                        <td><?php echo show($product["category"]); ?></td>
                        <td class="low"><?php echo (int)$product["quantity"]; ?> Units (<?php echo show(getStockStatus($product["quantity"], $limit)); ?>)</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">No low stock products.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
