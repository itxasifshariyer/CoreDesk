<?php
// Check login user ID, role and password
function findUserForLogin($conn, $userId, $role, $password) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $role = mysqli_real_escape_string($conn, $role);

    $sql = "SELECT * FROM users WHERE UPPER(id) = UPPER('$userId') AND role = '$role'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && !empty($user["password"]) && password_verify($password, $user["password"])) {
        return $user;
    }
    return null;
}

// Update name and email
function updateUserProfile($conn, $userId, $name, $email) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);

    $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}

// Change password
function changeUserPassword($conn, $userId, $newPassword) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = '$hashed' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}

// Get low stock limit from settings table
function getLowStockLimit($conn) {
    $sql = "SELECT setting_value FROM settings WHERE setting_key = 'low_stock_limit'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        return (int)$row["setting_value"];
    }
    return 5;
}

// Save low stock limit
function saveLowStockLimit($conn, $limit) {
    $limit = (int)$limit;
    $sql = "INSERT INTO settings (setting_key, setting_value)
            VALUES ('low_stock_limit', '$limit')
            ON DUPLICATE KEY UPDATE setting_value = '$limit'";
    return mysqli_query($conn, $sql);
}
?>
