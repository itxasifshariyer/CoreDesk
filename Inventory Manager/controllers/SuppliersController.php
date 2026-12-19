<?php
require_once BASE_PATH . "/models/Supplier.php";

class SuppliersController {
    public function index() {
        require_login();

        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_supplier"])) {
            $name = trim($_POST["name"] ?? "");
            $person = trim($_POST["person"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $address = trim($_POST["address"] ?? "");

            if ($name === "" || $person === "" || $phone === "" || $email === "" || $address === "") {
                $errors[] = "Please fill in all supplier fields.";
            }
            if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Enter a valid email address.";
            }
            if ($phone !== "" && !preg_match('/^01[0-9]{9}$/', $phone)) {
                $errors[] = "Enter a valid 11-digit Bangladesh phone number.";
            }

            if (count($errors) === 0) {
                $saved = Supplier::add([
                    "name" => $name,
                    "person" => $person,
                    "phone" => $phone,
                    "email" => $email,
                    "address" => $address
                ]);

                if ($saved) {
                    set_message("Supplier added successfully.");
                    redirect_to("suppliers");
                } else {
                    $errors[] = "Could not save supplier.";
                }
            }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
            Supplier::delete($_POST["delete_id"]);
            set_message("Supplier deleted successfully.");
            redirect_to("suppliers");
        }

        $suppliers = Supplier::getAll();

        render_view("suppliers/index", [
            "suppliers" => $suppliers,
            "errors" => $errors
        ], "suppliers", "Supplier Management");
    }
}
