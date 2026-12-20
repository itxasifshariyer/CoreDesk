<div class="page-heading">
    <h2>Edit Product</h2>
    <p>Update product details and stock information.</p>
</div>

<div class="box">
    <h3>Product Information</h3>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="<?php echo e(url('edit-product')); ?>">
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
            <a href="<?php echo e(url('manage-products')); ?>" class="outline-link">Cancel</a>
        </div>
    </form>
</div>
