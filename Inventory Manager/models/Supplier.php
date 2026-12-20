<?php
class Supplier {
    public static function getAll() {
        $sql = "SELECT
                    id,
                    name,
                    COALESCE(contact_person, '') AS person,
                    COALESCE(phone, '') AS phone,
                    COALESCE(email, '') AS email,
                    COALESCE(address, '') AS address
                FROM suppliers
                ORDER BY id ASC";
        $stmt = db()->query($sql);
        return $stmt->fetchAll();
    }

    public static function existsByName($name) {
        $stmt = db()->prepare("SELECT id FROM suppliers WHERE name = :name LIMIT 1");
        $stmt->execute([":name" => $name]);
        return (bool)$stmt->fetch();
    }

    public static function add($data) {
        $stmt = db()->prepare(
            "INSERT INTO suppliers (name, contact_person, phone, email, address)
             VALUES (:name, :contact_person, :phone, :email, :address)"
        );
        return $stmt->execute([
            ":name" => $data["name"],
            ":contact_person" => $data["person"],
            ":phone" => $data["phone"],
            ":email" => $data["email"],
            ":address" => $data["address"]
        ]);
    }

    public static function hasProducts($id) {
        $stmt = db()->prepare("SELECT COUNT(*) FROM products WHERE supplier_id = :id");
        $stmt->execute([":id" => (int)$id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function delete($id) {
        if (self::hasProducts($id)) {
            return false;
        }

        try {
            $stmt = db()->prepare("DELETE FROM suppliers WHERE id = :id");
            return $stmt->execute([":id" => (int)$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
