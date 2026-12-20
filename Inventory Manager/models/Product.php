<?php
class Product {
    public static function getCategories() {
        $stmt = db()->query("SELECT name FROM categories ORDER BY name ASC");
        $rows = $stmt->fetchAll();
        return array_column($rows, "name");
    }

    public static function getCategoryIdByName($name) {
        $stmt = db()->prepare("SELECT id FROM categories WHERE name = :name LIMIT 1");
        $stmt->execute([":name" => $name]);
        $row = $stmt->fetch();
        return $row ? (int)$row["id"] : null;
    }

    public static function getSupplierIdByName($name) {
        $stmt = db()->prepare("SELECT id FROM suppliers WHERE name = :name LIMIT 1");
        $stmt->execute([":name" => $name]);
        $row = $stmt->fetch();
        return $row ? (int)$row["id"] : null;
    }

    public static function getAll() {
        $sql = "SELECT
                    p.id,
                    p.name,
                    COALESCE(p.brand, '') AS brand,
                    COALESCE(c.name, 'Uncategorized') AS category,
                    COALESCE(s.name, '') AS supplier,
                    p.price,
                    p.stock AS quantity,
                    COALESCE(p.description, '') AS description,
                    p.status
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                ORDER BY p.id ASC";
        $stmt = db()->query($sql);
        return $stmt->fetchAll();
    }

    public static function findById($id) {
        $sql = "SELECT
                    p.id,
                    p.name,
                    COALESCE(p.brand, '') AS brand,
                    COALESCE(c.name, 'Uncategorized') AS category,
                    COALESCE(s.name, '') AS supplier,
                    p.price,
                    p.stock AS quantity,
                    COALESCE(p.description, '') AS description,
                    p.status
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE p.id = :id
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->execute([":id" => (int)$id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public static function add($data) {
        $category_id = self::getCategoryIdByName($data["category"]);
        $supplier_id = self::getSupplierIdByName($data["supplier"]);

        if ($category_id === null || $supplier_id === null) {
            return false;
        }

        $stmt = db()->prepare(
            "INSERT INTO products (name, brand, category_id, supplier_id, description, price, stock, status)
             VALUES (:name, :brand, :category_id, :supplier_id, :description, :price, :stock, 'Active')"
        );
        return $stmt->execute([
            ":name" => $data["name"],
            ":brand" => $data["brand"],
            ":category_id" => $category_id,
            ":supplier_id" => $supplier_id,
            ":description" => $data["description"],
            ":price" => (float)$data["price"],
            ":stock" => (int)$data["quantity"]
        ]);
    }

    public static function update($id, $data) {
        $category_id = self::getCategoryIdByName($data["category"]);
        $supplier_id = self::getSupplierIdByName($data["supplier"]);

        if ($category_id === null || $supplier_id === null) {
            return false;
        }

        $stmt = db()->prepare(
            "UPDATE products
             SET name = :name,
                 brand = :brand,
                 category_id = :category_id,
                 supplier_id = :supplier_id,
                 description = :description,
                 price = :price,
                 stock = :stock
             WHERE id = :id"
        );
        return $stmt->execute([
            ":id" => (int)$id,
            ":name" => $data["name"],
            ":brand" => $data["brand"],
            ":category_id" => $category_id,
            ":supplier_id" => $supplier_id,
            ":description" => $data["description"],
            ":price" => (float)$data["price"],
            ":stock" => (int)$data["quantity"]
        ]);
    }

    public static function updateStock($id, $quantity, $price) {
        $existing = self::findById($id);
        if (!$existing) {
            return false;
        }

        $stmt = db()->prepare("UPDATE products SET stock = :stock, price = :price WHERE id = :id");
        return $stmt->execute([
            ":id" => (int)$id,
            ":stock" => (int)$quantity,
            ":price" => (float)$price
        ]);
    }

    public static function isReferenced($id) {
        $stmt1 = db()->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = :id");
        $stmt1->execute([":id" => (int)$id]);
        if ((int)$stmt1->fetchColumn() > 0) {
            return true;
        }

        $stmt2 = db()->prepare("SELECT COUNT(*) FROM cart_items WHERE product_id = :id");
        $stmt2->execute([":id" => (int)$id]);
        return (int)$stmt2->fetchColumn() > 0;
    }

    public static function delete($id) {
        if (self::isReferenced($id)) {
            return false;
        }

        try {
            $stmt = db()->prepare("DELETE FROM products WHERE id = :id");
            return $stmt->execute([":id" => (int)$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function filter($search = "", $category = "") {
        $sql = "SELECT
                    p.id,
                    p.name,
                    COALESCE(p.brand, '') AS brand,
                    COALESCE(c.name, 'Uncategorized') AS category,
                    COALESCE(s.name, '') AS supplier,
                    p.price,
                    p.stock AS quantity,
                    COALESCE(p.description, '') AS description,
                    p.status
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE 1=1";
        $params = [];

        if ($search !== "") {
            $sql .= " AND (CAST(p.id AS CHAR) LIKE :search_id OR p.name LIKE :search_name OR COALESCE(p.brand, '') LIKE :search_brand)";
            $like = "%" . $search . "%";
            $params[":search_id"] = $like;
            $params[":search_name"] = $like;
            $params[":search_brand"] = $like;
        }

        if ($category !== "") {
            $sql .= " AND c.name = :category";
            $params[":category"] = $category;
        }

        $sql .= " ORDER BY p.id ASC";

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getLowStock($limit) {
        $sql = "SELECT
                    p.id,
                    p.name,
                    COALESCE(p.brand, '') AS brand,
                    COALESCE(c.name, 'Uncategorized') AS category,
                    COALESCE(s.name, '') AS supplier,
                    p.price,
                    p.stock AS quantity,
                    COALESCE(p.description, '') AS description,
                    p.status
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE p.stock <= :limit
                ORDER BY p.stock ASC, p.id ASC";
        $stmt = db()->prepare($sql);
        $stmt->bindValue(":limit", (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getStats($limit) {
        $products = self::getAll();
        $total_stock = 0;
        $low_products = [];
        $out_count = 0;

        foreach ($products as $product) {
            $quantity = (int)$product["quantity"];
            $total_stock += $quantity;

            if ($quantity === 0) {
                $out_count++;
                $low_products[] = $product;
            } elseif ($quantity <= (int)$limit) {
                $low_products[] = $product;
            }
        }

        return [
            "total_products" => count($products),
            "total_stock" => $total_stock,
            "low_products" => $low_products,
            "low_count" => count($low_products),
            "out_count" => $out_count
        ];
    }
}
