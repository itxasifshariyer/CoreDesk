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
                    <td><?php echo show($product["id"]); ?></td>
                    <td><?php echo show($product["name"]); ?></td>
                    <td>
                        <form method="post" action="<?php echo pageLink('stock'); ?>" id="stock-<?php echo show($product["id"]); ?>">
                            <input type="number" name="quantity" value="<?php echo (int)$product["quantity"]; ?>" min="0" step="1" class="stock-input" required>
                            <input type="hidden" name="product_id" value="<?php echo show($product["id"]); ?>">
                        </form>
                    </td>
                    <td><input form="stock-<?php echo show($product["id"]); ?>" type="number" name="price" value="<?php echo show($product["price"]); ?>" min="0.01" step="0.01" class="stock-input" required></td>
                    <td><button form="stock-<?php echo show($product["id"]); ?>" class="small" type="submit">Update</button></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
