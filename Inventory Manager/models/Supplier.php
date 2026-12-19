<?php
class Supplier {
    public static function getAll() {
        return load_data("suppliers");
    }

    public static function existsByName($name) {
        $suppliers = self::getAll();
        foreach ($suppliers as $supplier) {
            if ($supplier["name"] === $name) {
                return true;
            }
        }
        return false;
    }

    public static function add($data) {
        $suppliers = self::getAll();
        $suppliers[] = [
            "id" => next_id($suppliers, "SUP"),
            "name" => $data["name"],
            "person" => $data["person"],
            "phone" => $data["phone"],
            "email" => $data["email"],
            "address" => $data["address"]
        ];
        return save_data("suppliers", $suppliers);
    }

    public static function delete($id) {
        $suppliers = self::getAll();
        $new_suppliers = [];
        foreach ($suppliers as $supplier) {
            if ($supplier["id"] !== $id) {
                $new_suppliers[] = $supplier;
            }
        }
        return save_data("suppliers", $new_suppliers);
    }
}
