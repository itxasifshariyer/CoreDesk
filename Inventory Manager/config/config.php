<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define("BASE_PATH", dirname(__DIR__));

require_once BASE_PATH . "/config/database.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function url($page, $params = []) {
    $query = array_merge(["page" => $page], $params);
    return "index.php?" . http_build_query($query);
}

function redirect_to($page, $params = []) {
    header("Location: " . url($page, $params));
    exit;
}

function set_message($message, $type = "success") {
    $_SESSION["message"] = $message;
    $_SESSION["message_type"] = $type;
}

function show_message() {
    if (!empty($_SESSION["message"])) {
        $message = e($_SESSION["message"]);
        $type = !empty($_SESSION["message_type"]) ? $_SESSION["message_type"] : "success";
        echo '<p class="' . e($type === "error" ? "error" : "message") . '">' . $message . '</p>';
        unset($_SESSION["message"], $_SESSION["message_type"]);
    }
}

function get_current_user_data() {
    if (empty($_SESSION["user_id"])) {
        return null;
    }

    $stmt = db()->prepare("SELECT id, name, email, role, password FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([":id" => $_SESSION["user_id"]]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_login() {
    if (!get_current_user_data()) {
        redirect_to("login");
    }
}

function next_id($items, $prefix) {
    $largest = 100;
    foreach ($items as $item) {
        if (!empty($item["id"]) && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $item["id"], $matches)) {
            $number = (int)$matches[1];
            if ($number > $largest) {
                $largest = $number;
            }
        }
    }
    return $prefix . ($largest + 1);
}

function product_status($quantity, $limit) {
    if ((int)$quantity === 0) {
        return "Out of Stock";
    }
    if ((int)$quantity <= (int)$limit) {
        return "Low Stock";
    }
    return "In Stock";
}

function render_view($view_path, $data = [], $active_page = "", $page_title = "CoreDesk", $use_layout = true) {
    extract($data, EXTR_SKIP);

    if ($use_layout) {
        require BASE_PATH . "/views/layout/header.php";
    }

    require BASE_PATH . "/views/" . $view_path . ".php";

    if ($use_layout) {
        require BASE_PATH . "/views/layout/footer.php";
    }
}
