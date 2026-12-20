<?php
// Get all suppliers
function getAllSuppliers($conn) {
    $list = [];
    $sql = "SELECT id, name, contact_person AS person, phone, email, address
            FROM suppliers
            ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    return $list;
}

// Check if supplier name exists
function supplierExists($conn, $name) {
    $name = mysqli_real_escape_string($conn, $name);
    $sql = "SELECT id FROM suppliers WHERE name = '$name'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        return true;
    }
    return false;
}

// Add new supplier
function addSupplier($conn, $name, $person, $phone, $email, $address) {
    $name = mysqli_real_escape_string($conn, $name);
    $person = mysqli_real_escape_string($conn, $person);
    $phone = mysqli_real_escape_string($conn, $phone);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);

    $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address)
            VALUES ('$name', '$person', '$phone', '$email', '$address')";
    return mysqli_query($conn, $sql);
}

// Delete supplier (only if no products use it)
function deleteSupplier($conn, $id) {
    $id = (int)$id;

    $check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE supplier_id = $id");
    $row = mysqli_fetch_assoc($check);
    if ($row["total"] > 0) {
        return false;
    }

    return mysqli_query($conn, "DELETE FROM suppliers WHERE id = $id");
}
?>
