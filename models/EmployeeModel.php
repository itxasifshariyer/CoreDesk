<?php
require_once __DIR__ . "/../config/db.php";

// Validate employee input fields
function isValidEmployee($name, $position, $status) {
    $allowedPositions = array(
        "Senior Technician",
        "Junior Technician",
        "Sales Manager",
        "Salesperson",
        "Inventory Specialist"
    );
    $allowedStatuses = array("Active", "On Leave", "Inactive");

    if ($name === "" || strlen($name) < 3) {
        return "Server Validation: Employee name must be at least 3 characters long.";
    }
    if (!in_array($position, $allowedPositions)) {
        return "Server Validation: Invalid employee position selected.";
    }
    if (!in_array($status, $allowedStatuses)) {
        return "Server Validation: Invalid employee status selected.";
    }
    return "";
}

// Fetch all employees (with optional search filter)
function getAllEmployees($search = "") {
    global $conn;

    if ($search !== "") {
        $like = "%" . $search . "%";
        $sql = "SELECT id, emp_code, full_name, position, status 
                FROM employees 
                WHERE emp_code LIKE ? OR full_name LIKE ? OR position LIKE ? OR status LIKE ? 
                ORDER BY id DESC";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $like, $like);
    } else {
        $sql = "SELECT id, emp_code, full_name, position, status 
                FROM employees 
                ORDER BY id DESC";
        $stmt = mysqli_prepare($conn, $sql);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $employees = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $employees[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $employees;
}

// Generate the next sequential employee code (e.g. EMP105)
function getNextEmpCode() {
    global $conn;

    $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM employees");
    $row = mysqli_fetch_assoc($result);
    $nextNum = ($row && $row["max_id"]) ? (101 + intval($row["max_id"])) : 101;
    return "EMP" . $nextNum;
}

// Insert a new employee into MySQL
function addEmployeeToDB($name, $position, $status) {
    global $conn;

    $empCode = getNextEmpCode();
    $sql = "INSERT INTO employees (emp_code, full_name, position, status) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $empCode, $name, $position, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? $empCode : false;
}

// Update an employee's position or status in MySQL
function updateEmployeeInDB($empCode, $position, $status) {
    global $conn;

    $sql = "UPDATE employees SET position = ?, status = ? WHERE emp_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $position, $status, $empCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}

// Delete an employee from MySQL
function deleteEmployeeFromDB($empCode) {
    global $conn;

    $sql = "DELETE FROM employees WHERE emp_code = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $empCode);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>