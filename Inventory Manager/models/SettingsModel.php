<?php
function userIdExists($conn, $userId) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE UPPER(id) = UPPER('$userId') LIMIT 1"));
    return $row ? true : false;
}

function updateSettingsProfile($conn, $oldId, $newId, $name, $email) {
    $oldId = mysqli_real_escape_string($conn, $oldId);
    $newId = mysqli_real_escape_string($conn, $newId);
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);

    if ($newId != $oldId) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
        $sql = "UPDATE users SET id = '$newId', name = '$name', email = '$email' WHERE id = '$oldId'";
        $ok = mysqli_query($conn, $sql);
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
        return $ok;
    }

    $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$oldId'";
    return mysqli_query($conn, $sql);
}

function updateSettingsPassword($conn, $userId, $newPassword) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = '$hashed' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}
?>
