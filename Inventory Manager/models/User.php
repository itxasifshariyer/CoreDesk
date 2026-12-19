<?php
class User {
    public static function getAll() {
        return load_data("users");
    }

    public static function getCurrent() {
        return get_current_user_data();
    }

    public static function authenticate($user_id, $role, $password) {
        $users = self::getAll();

        foreach ($users as $user) {
            if (
                strtoupper($user["id"]) === strtoupper($user_id) &&
                $user["role"] === $role &&
                password_verify($password, $user["password"])
            ) {
                return $user;
            }
        }

        return null;
    }

    public static function updateProfile($user_id, $name, $email) {
        $users = self::getAll();
        $found = false;

        foreach ($users as $index => $user) {
            if ($user["id"] === $user_id) {
                $users[$index]["name"] = $name;
                $users[$index]["email"] = $email;
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return save_data("users", $users);
    }

    public static function changePassword($user_id, $new_password) {
        $users = self::getAll();
        $found = false;

        foreach ($users as $index => $user) {
            if ($user["id"] === $user_id) {
                $users[$index]["password"] = password_hash($new_password, PASSWORD_DEFAULT);
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        return save_data("users", $users);
    }

    public static function getSettings() {
        return load_data("settings");
    }

    public static function getLowStockLimit() {
        $settings = self::getSettings();
        return (int)($settings["low_stock_limit"] ?? 5);
    }

    public static function saveLowStockLimit($limit) {
        $settings = self::getSettings();
        $settings["low_stock_limit"] = (int)$limit;
        return save_data("settings", $settings);
    }
}
