<?php
require_once __DIR__ . "/../config/db.php";

function isValidProfile($fullName, $email, $phone, $branch) {
    $allowedBranches = array(
        "Management - Agargaon Branch",
        "Management - Multiplan Branch",
        "Head Office - Dhaka"
    );

    if ($fullName === "" || strlen($fullName) < 3) {
        return "Server Validation: Full Name must be at least 3 characters long.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Server Validation: Please enter a valid Email Address.";
    }
    if ($phone === "" || strlen($phone) < 7) {
        return "Server Validation: Please enter a valid Phone Number.";
    }
    if (!in_array($branch, $allowedBranches)) {
        return "Server Validation: Invalid Department / Branch selected.";
    }
    return "";
}

function getAdminProfile($userid) {
    global $conn;

    $sql = "SELECT user_code AS userid, full_name AS username, role, designation, email, phone, branch, joined_date, status 
            FROM users 
            WHERE user_code = ? 
            LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $userid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row) {
        return $row;
    }

    return array(
        "userid" => $userid,
        "username" => $_SESSION["username"],
        "role" => "System Administrator",
        "designation" => "System Administrator",
        "email" => "asif.admin@coredesk.com",
        "phone" => "01711-000101",
        "branch" => "Management - Agargaon Branch",
        "joined_date" => "2025-01-15",
        "status" => "Active"
    );
}

function updateAdminProfileInDB($userid, $fullName, $email, $phone, $branch) {
    global $conn;

    $sql = "UPDATE users 
            SET full_name = ?, email = ?, phone = ?, branch = ? 
            WHERE user_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $fullName, $email, $phone, $branch, $userid);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>