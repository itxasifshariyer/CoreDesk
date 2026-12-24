<?php
function getAllSuppliersList($conn) {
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

function insertSupplier($conn, $name, $person, $phone, $email, $address) {
    $name = mysqli_real_escape_string($conn, $name);
    $person = mysqli_real_escape_string($conn, $person);
    $phone = mysqli_real_escape_string($conn, $phone);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);

    $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address)
            VALUES ('$name', '$person', '$phone', '$email', '$address')";
    return mysqli_query($conn, $sql);
}

// skip delete if supplier has products
function removeSupplier($conn, $id) {
    $id = (int)$id;

    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE supplier_id = $id"));
    if ($row["total"] > 0) {
        return false;
    }

    return mysqli_query($conn, "DELETE FROM suppliers WHERE id = $id");
}
?>
