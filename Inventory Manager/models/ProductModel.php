<?php
// Get all category names
function getAllCategories($conn) {
    $list = [];
    $sql = "SELECT name FROM categories ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row["name"];
    }
    return $list;
}

// Get category id from name
function getCategoryId($conn, $name) {
    $name = mysqli_real_escape_string($conn, $name);
    $sql = "SELECT id FROM categories WHERE name = '$name'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        return $row["id"];
    }
    return 0;
}

// Get supplier id from name
function getSupplierId($conn, $name) {
    $name = mysqli_real_escape_string($conn, $name);
    $sql = "SELECT id FROM suppliers WHERE name = '$name'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        return $row["id"];
    }
    return 0;
}

// Get all products
function getAllProducts($conn) {
    $list = [];
    $sql = "SELECT p.id, p.name, p.brand, c.name AS category, s.name AS supplier,
                   p.price, p.stock AS quantity, p.description
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            ORDER BY p.id ASC";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

// Get one product by id
function getProductById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT p.id, p.name, p.brand, c.name AS category, s.name AS supplier,
                   p.price, p.stock AS quantity, p.description
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            WHERE p.id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Add new product
function addProduct($conn, $name, $brand, $category, $supplier, $price, $qty, $description) {
    $categoryId = getCategoryId($conn, $category);
    $supplierId = getSupplierId($conn, $supplier);

    if ($categoryId == 0 || $supplierId == 0) {
        return false;
    }

    $name = mysqli_real_escape_string($conn, $name);
    $brand = mysqli_real_escape_string($conn, $brand);
    $description = mysqli_real_escape_string($conn, $description);
    $price = (float)$price;
    $qty = (int)$qty;

    $sql = "INSERT INTO products (name, brand, category_id, supplier_id, description, price, stock, status)
            VALUES ('$name', '$brand', $categoryId, $supplierId, '$description', $price, $qty, 'Active')";
    return mysqli_query($conn, $sql);
}

// Update product
function updateProduct($conn, $id, $name, $brand, $category, $supplier, $price, $qty, $description) {
    $categoryId = getCategoryId($conn, $category);
    $supplierId = getSupplierId($conn, $supplier);

    if ($categoryId == 0 || $supplierId == 0) {
        return false;
    }

    $id = (int)$id;
    $name = mysqli_real_escape_string($conn, $name);
    $brand = mysqli_real_escape_string($conn, $brand);
    $description = mysqli_real_escape_string($conn, $description);
    $price = (float)$price;
    $qty = (int)$qty;

    $sql = "UPDATE products
            SET name = '$name', brand = '$brand', category_id = $categoryId,
                supplier_id = $supplierId, description = '$description',
                price = $price, stock = $qty
            WHERE id = $id";
    return mysqli_query($conn, $sql);
}

// Update stock and price only
function updateProductStock($conn, $id, $qty, $price) {
    $id = (int)$id;
    $qty = (int)$qty;
    $price = (float)$price;

    if (getProductById($conn, $id) == null) {
        return false;
    }

    $sql = "UPDATE products SET stock = $qty, price = $price WHERE id = $id";
    return mysqli_query($conn, $sql);
}

// Delete product (only if not used in orders or cart)
function deleteProduct($conn, $id) {
    $id = (int)$id;

    $check1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM order_items WHERE product_id = $id");
    $row1 = mysqli_fetch_assoc($check1);
    if ($row1["total"] > 0) {
        return false;
    }

    $check2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cart_items WHERE product_id = $id");
    $row2 = mysqli_fetch_assoc($check2);
    if ($row2["total"] > 0) {
        return false;
    }

    return mysqli_query($conn, "DELETE FROM products WHERE id = $id");
}

// Search products
function searchProducts($conn, $search, $category) {
    $allProducts = getAllProducts($conn);
    $result = [];

    foreach ($allProducts as $product) {
        $matchSearch = true;
        if ($search != "") {
            $s = strtolower($search);
            $idText = strtolower((string)$product["id"]);
            $nameText = strtolower($product["name"]);
            $brandText = strtolower((string)$product["brand"]);

            if (strpos($idText, $s) === false && strpos($nameText, $s) === false && strpos($brandText, $s) === false) {
                $matchSearch = false;
            }
        }

        $matchCategory = true;
        if ($category != "" && $product["category"] != $category) {
            $matchCategory = false;
        }

        if ($matchSearch && $matchCategory) {
            $result[] = $product;
        }
    }

    return $result;
}

// Get low stock products
function getLowStockProducts($conn, $limit) {
    $allProducts = getAllProducts($conn);
    $list = [];

    foreach ($allProducts as $product) {
        if ($product["quantity"] <= $limit) {
            $list[] = $product;
        }
    }
    return $list;
}
?>
