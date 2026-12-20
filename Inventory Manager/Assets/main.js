function togglePassword() {
    var password = document.getElementById("password");
    if (!password) {
        return;
    }
    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}

function confirmDelete(message) {
    return confirm(message || "Are you sure you want to delete this item?");
}
