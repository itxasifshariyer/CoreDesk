<div class="page-heading">
    <h2>Add New Product</h2>
    <p>Enter product details to add a new item to inventory.</p>
</div>

<div class="box">
    <h3>Product Information</h3>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?php echo show($error); ?></p>
    <?php endforeach; ?>

    <form method="post" action="<?php echo pageLink('addproduct'); ?>">
        <label>Product ID:</label>
        <input type="text" name="productId" placeholder="e.g. PRD101 or P-01" value="<?php echo show($product_id); ?>" required>

        <div class="two-columns">
            <div>
                <label>Product Name:</label>
                <input type="text" name="productName" value="<?php echo show($name); ?>" required>
            </div>
            <div>
                <label>Brand:</label>
                <input type="text" name="brand" value="<?php echo show($brand); ?>" required>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Category:</label>
                <select name="category" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $one_category): ?>
                        <option value="<?php echo show($one_category); ?>" <?php echo $category === $one_category ? "selected" : ""; ?>>
                            <?php echo show($one_category); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Supplier:</label>
                <select name="supplier" required>
                    <option value="">Select Supplier</option>
                    <?php foreach ($suppliers as $one_supplier): ?>
                        <option value="<?php echo show($one_supplier["name"]); ?>" <?php echo $supplier === $one_supplier["name"] ? "selected" : ""; ?>>
                            <?php echo show($one_supplier["name"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="two-columns">
            <div>
                <label>Price (Tk):</label>
                <input type="number" name="price" min="0.01" step="0.01" value="<?php echo show($price); ?>" required>
            </div>
            <div>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="0" step="1" value="<?php echo show($quantity); ?>" required>
            </div>
        </div>

        <label>Description:</label>
        <textarea name="description"><?php echo show($description); ?></textarea>

        <div class="buttons">
            <button type="submit">Add Product</button>
            <a href="<?php echo pageLink('manageproducts'); ?>" class="outline-link">Cancel</a>
        </div>
    </form>
</div>
