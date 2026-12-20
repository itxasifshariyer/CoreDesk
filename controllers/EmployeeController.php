<?php
require_once "config/auth.php";
require_once "models/EmployeeModel.php";
requireAdminLogin();

$empPhpMsg = "";
$empPhpSuccess = false;
$enteredEmpName = "";
$selectedEmpPos = "Senior Technician";
$selectedEmpStatus = "Active";
$searchQuery = isset($_GET["search"]) ? cleanInput($_GET["search"]) : "";

// Handle Add Employee
if (isset($_POST["add_emp_btn"])) {
    $enteredEmpName = isset($_POST["emp_name"]) ? cleanInput($_POST["emp_name"]) : "";
    $selectedEmpPos = isset($_POST["emp_position"]) ? cleanInput($_POST["emp_position"]) : "Senior Technician";
    $selectedEmpStatus = isset($_POST["emp_status"]) ? cleanInput($_POST["emp_status"]) : "Active";

    $validationError = isValidEmployee($enteredEmpName, $selectedEmpPos, $selectedEmpStatus);

    if ($validationError !== "") {
        $empPhpMsg = $validationError;
        $empPhpSuccess = false;
    } else {
        $newCode = addEmployeeToDB($enteredEmpName, $selectedEmpPos, $selectedEmpStatus);
        if ($newCode) {
            $empPhpMsg = "Employee '" . $enteredEmpName . "' (" . $newCode . ") added to database!";
            $empPhpSuccess = true;
            $enteredEmpName = "";
        } else {
            $empPhpMsg = "Database Error: Could not add employee.";
            $empPhpSuccess = false;
        }
    }
}

// Handle Update Employee Position / Status
if (isset($_POST["update_emp_btn"])) {
    $empCode = isset($_POST["emp_code"]) ? cleanInput($_POST["emp_code"]) : "";
    $newPos = isset($_POST["emp_position"]) ? cleanInput($_POST["emp_position"]) : "Senior Technician";
    $newStatus = isset($_POST["emp_status"]) ? cleanInput($_POST["emp_status"]) : "Active";

    if ($empCode !== "" && updateEmployeeInDB($empCode, $newPos, $newStatus)) {
        $empPhpMsg = "Employee " . $empCode . " updated successfully!";
        $empPhpSuccess = true;
    } else {
        $empPhpMsg = "Database Error: Could not update employee.";
        $empPhpSuccess = false;
    }
}

// Handle Delete Employee
if (isset($_POST["delete_emp_btn"])) {
    $empCode = isset($_POST["emp_code"]) ? cleanInput($_POST["emp_code"]) : "";

    if ($empCode !== "" && deleteEmployeeFromDB($empCode)) {
        $empPhpMsg = "Employee " . $empCode . " deleted from database.";
        $empPhpSuccess = true;
    } else {
        $empPhpMsg = "Database Error: Could not delete employee.";
        $empPhpSuccess = false;
    }
}

// Load live employee list from MySQL for the view
$employees = getAllEmployees($searchQuery);

require "views/admin/employees.view.php";
?>