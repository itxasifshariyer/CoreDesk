<?php
function saveProfileInfo($conn, $userId, $name, $email) {
    $userId = mysqli_real_escape_string($conn, $userId);
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);

    $sql = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$userId'";
    return mysqli_query($conn, $sql);
}
?>
