<?php
require_once __DIR__ . "/../config/db.php";

// Map database roles to their dashboard redirect paths
function getRoleRedirect($role) {
    $redirects = array(
        "admin" => "index.php?page=dashboard",
        "customer" => "customer.dashboard.html",
        "salesperson" => "Sales-dashboard.html",
        "inventory" => "inventory.dashboard.html"
    );
    return isset($redirects[$role]) ? $redirects[$role] : "index.php?page=login";
}

// Fetch a single active user row from MySQL by role and user_code
function findUserByRoleAndId($role, $userId) {
    global $conn;

    $sql = "SELECT id, user_code, full_name, role, password, designation, email, phone, branch, joined_date, status 
            FROM users 
            WHERE role = ? AND user_code = ? AND status = 'Active' 
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $role, $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user) {
        $user["id"] = $user["user_code"];
        $user["name"] = $user["full_name"];
        $user["redirect"] = getRoleRedirect($user["role"]);
    }

    return $user;
}

// Check if role and user ID follow a valid format
function isValidUser($role, $userId) {
    $allowedRoles = array("admin", "customer", "salesperson", "inventory");
    if (!in_array($role, $allowedRoles)) {
        return false;
    }
    if ($userId === "" || strlen($userId) < 4) {
        return false;
    }
    return true;
}

// Check if User ID and Password match the selected role in MySQL
function credentialsMatch($role, $userId, $password) {
    if (!isValidUser($role, $userId)) {
        return false;
    }

    $user = findUserByRoleAndId($role, $userId);
    if ($user && $user["password"] === $password) {
        return $user;
    }

    return false;
}
?>