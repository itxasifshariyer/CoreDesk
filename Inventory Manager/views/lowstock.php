<div class="page-heading">
    <h2>Low Stock Products</h2>
    <p>Products with <?php echo (int)$limit; ?> or fewer remaining units.</p>
</div>

<table class="summary">
    <tr>
        <td><strong>Low Stock Alert Limit</strong><span><?php echo (int)$limit; ?> Units</span></td>
        <td><strong>Low Stock</strong><span class="low"><?php echo count($low_products) - $out_count; ?> Products</span></td>
        <td><strong>Out of Stock</strong><span class="low"><?php echo (int)$out_count; ?> Products</span></td>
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
                    <?php $status = getStockStatus($product["quantity"], $limit); ?>
                    <tr>
                        <td><?php echo show($product["id"]); ?></td>
                        <td><?php echo show($product["name"]); ?></td>
                        <td><?php echo show($product["category"]); ?></td>
                        <td><?php echo (int)$product["quantity"]; ?></td>
                        <td class="low"><?php echo show($status); ?></td>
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
    <form method="post" action="<?php echo pageLink('lowstock'); ?>">
        <label>Low Stock Threshold:</label>
        <input type="number" name="limit" value="<?php echo (int)$limit; ?>" min="0" step="1" required>
        <div class="buttons">
            <button type="submit">Save Threshold</button>
        </div>
    </form>
</div>
