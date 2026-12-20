<?php
function updateSettingsProfile($conn, $userId, $name, $email) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);

    $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}

function updateSettingsPassword($conn, $userId, $newPassword) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password = '$hashed' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}
?>
