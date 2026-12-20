<?php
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
?>
