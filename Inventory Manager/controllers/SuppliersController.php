<?php
require_once "models/SupplierModel.php";

checkLogin($conn);

$errors = [];

// Add supplier
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_supplier"])) {
    $name = trim($_POST["name"]);
    $person = trim($_POST["person"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);

    if ($name == "" || $person == "" || $phone == "" || $email == "" || $address == "") {
        $errors[] = "Please fill in all supplier fields.";
    }
    if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($phone != "" && !preg_match('/^01[0-9]{9}$/', $phone)) {
        $errors[] = "Enter a valid 11-digit Bangladesh phone number.";
    }

    if (count($errors) == 0) {
        if (addSupplier($conn, $name, $person, $phone, $email, $address)) {
            setMessage("Supplier added successfully.");
            goToPage("suppliers");
        } else {
            $errors[] = "Could not save supplier.";
        }
    }
}

// Delete supplier
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_id"])) {
    if (deleteSupplier($conn, $_POST["delete_id"])) {
        setMessage("Supplier deleted successfully.");
    } else {
        setMessage("Cannot delete this supplier because products are linked to it.", "error");
    }
    goToPage("suppliers");
}

$suppliers = getAllSuppliers($conn);

showHeader($conn, "suppliers", "Supplier Management");
require "views/suppliers.php";
showFooter();
?>
