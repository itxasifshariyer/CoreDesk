<?php
class User {
    public static function getAll() {
        $stmt = db()->query("SELECT id, name, username, COALESCE(email, '') AS email, COALESCE(phone, '') AS phone, role, password, status FROM users ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public static function getCurrent() {
        return get_current_user_data();
    }

    public static function authenticate($user_id, $role, $password) {
        $stmt = db()->prepare(
            "SELECT id, name, username, COALESCE(email, '') AS email, role, password, status
             FROM users
             WHERE UPPER(id) = UPPER(:id) AND role = :role
             LIMIT 1"
        );
        $stmt->execute([
            ":id" => $user_id,
            ":role" => $role
        ]);
        $user = $stmt->fetch();

        if ($user && !empty($user["password"]) && password_verify($password, $user["password"])) {
            return $user;
        }

        return null;
    }

    public static function updateProfile($user_id, $name, $email) {
        $stmt = db()->prepare("UPDATE users SET name = :name, email = :email WHERE id = :id");
        return $stmt->execute([
            ":id" => $user_id,
            ":name" => $name,
            ":email" => $email
        ]);
    }

    public static function changePassword($user_id, $new_password) {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = db()->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([
            ":id" => $user_id,
            ":password" => $hash
        ]);
    }

    public static function getLowStockLimit() {
        $stmt = db()->prepare("SELECT setting_value FROM settings WHERE setting_key = 'low_stock_limit' LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? (int)$row["setting_value"] : 5;
    }

    public static function saveLowStockLimit($limit) {
        $stmt = db()->prepare(
            "INSERT INTO settings (setting_key, setting_value)
             VALUES ('low_stock_limit', :value)
             ON DUPLICATE KEY UPDATE setting_value = :value_update"
        );
        $val = (string)(int)$limit;
        return $stmt->execute([
            ":value" => $val,
            ":value_update" => $val
        ]);
    }
}
