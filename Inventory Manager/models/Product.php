<?php
class Product {
    private static $categories = [
        "Graphics Card",
        "Processor",
        "RAM",
        "Storage",
        "Motherboard",
        "Power Supply",
        "Accessories"
    ];

    public static function getCategories() {
        return self::$categories;
    }

    public static function getAll() {
        return load_data("products");
    }

    public static function findById($id) {
        $products = self::getAll();
        foreach ($products as $product) {
            if ($product["id"] === $id) {
                return $product;
            }
        }
        return null;
    }

    public static function add($data) {
        $products = self::getAll();
        $products[] = [
            "id" => next_id($products, "PRD"),
            "name" => $data["name"],
            "brand" => $data["brand"],
            "category" => $data["category"],
            "supplier" => $data["supplier"],
            "price" => (float)$data["price"],
            "quantity" => (int)$data["quantity"],
            "description" => $data["description"]
        ];
        return save_data("products", $products);
    }

    public static function update($id, $data) {
        $products = self::getAll();
        $found = false;

        foreach ($products as $index => $product) {
            if ($product["id"] === $id) {
                $products[$index]["name"] = $data["name"];
                $products[$index]["brand"] = $data["brand"];
                $products[$index]["category"] = $data["category"];
                $products[$index]["supplier"] = $data["supplier"];
                $products[$index]["price"] = (float)$data["price"];
                $products[$index]["quantity"] = (int)$data["quantity"];
                $products[$index]["description"] = $data["description"];
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return save_data("products", $products);
    }

    public static function updateStock($id, $quantity, $price) {
        $products = self::getAll();
        $found = false;

        foreach ($products as $index => $product) {
            if ($product["id"] === $id) {
                $products[$index]["quantity"] = (int)$quantity;
                $products[$index]["price"] = (float)$price;
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return save_data("products", $products);
    }

    public static function delete($id) {
        $products = self::getAll();
        $new_products = [];
        foreach ($products as $product) {
            if ($product["id"] !== $id) {
                $new_products[] = $product;
            }
        }
        return save_data("products", $new_products);
    }

    public static function filter($search = "", $category = "") {
        $products = self::getAll();
        $filtered = [];

        foreach ($products as $product) {
            $matches_search = $search === "" ||
                stripos($product["id"], $search) !== false ||
                stripos($product["name"], $search) !== false ||
                stripos($product["brand"], $search) !== false;

            $matches_category = $category === "" || $product["category"] === $category;

            if ($matches_search && $matches_category) {
                $filtered[] = $product;
            }
        }

        return $filtered;
    }

    public static function getLowStock($limit) {
        $products = self::getAll();
        $low_products = [];

        foreach ($products as $product) {
            if ((int)$product["quantity"] <= (int)$limit) {
                $low_products[] = $product;
            }
        }

        return $low_products;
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
