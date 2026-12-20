<div class="page-heading">
    <h2>Manage Products</h2>
    <p>View, search, edit, and remove inventory products.</p>
</div>

<table class="summary">
    <tr>
        <td><strong>Products</strong><span><?php echo (int)$total_products; ?> Items</span></td>
        <td><strong>Total Stock</strong><span><?php echo (int)$total_stock; ?> Units</span></td>
        <td><strong>Low Stock</strong><span class="low"><?php echo (int)$low_count; ?> Alerts</span></td>
    </tr>
</table>

<div class="content-card">
    <div class="card-title-row">
        <h3>Product List</h3>
        <a href="<?php echo e(url('add-product')); ?>" class="outline-link">+ Add New Product</a>
    </div>

    <form method="get" action="index.php" class="search-row">
        <input type="hidden" name="page" value="manage-products">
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
        <a href="<?php echo e(url('manage-products')); ?>" class="outline-link">Reset</a>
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
                            <a class="outline-link" href="<?php echo e(url('edit-product', ['id' => $product['id']])); ?>">Edit</a>
                            <form method="post" action="<?php echo e(url('manage-products')); ?>" style="display:inline;" onsubmit="return confirmDelete('Delete this product?');">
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
