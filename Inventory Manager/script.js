// Add Product Page
function productValidation() {
  var name = document.getElementById("productName").value;
  var brand = document.getElementById("brand").value;
  var category = document.getElementById("category").value;
  var supplier = document.getElementById("supplier").value;
  var price = document.getElementById("price").value;
  var quantity = document.getElementById("quantity").value;
  var message = document.getElementById("productMessage");

  if (
    name == "" ||
    brand == "" ||
    category == "" ||
    supplier == "" ||
    price == "" ||
    quantity == ""
  ) {
    message.innerHTML = "Please fill in all required fields.";
    message.className = "error";
  } else if (Number(price) <= 0) {
    message.innerHTML = "Price must be greater than 0.";
    message.className = "error";
  } else if (Number(quantity) < 0 || Number(quantity) % 1 != 0) {
    message.innerHTML = "Enter a valid stock quantity.";
    message.className = "error";
  } else {
    message.innerHTML = "Validation successful!";
    message.className = "message";
  }
  return false;
}

// Edit Product Page
function editValidation() {
  var name = document.getElementById("productName").value;
  var brand = document.getElementById("brand").value;
  var price = document.getElementById("price").value;
  var quantity = document.getElementById("quantity").value;
  var message = document.getElementById("editMessage");

  if (name == "" || brand == "" || price == "" || quantity == "") {
    message.innerHTML = "Please fill in all fields.";
    message.className = "error";
  } else if (
    Number(price) <= 0 ||
    Number(quantity) < 0 ||
    Number(quantity) % 1 != 0
  ) {
    message.innerHTML = "Enter valid price and quantity.";
    message.className = "error";
  } else {
    message.innerHTML = "Validation successful!";
    message.className = "message";
  }
  return false;
}

// Low Stock Page
function limitValidation() {
  var limit = document.getElementById("limit").value;
  var message = document.getElementById("limitMessage");

  if (limit == "" || Number(limit) < 0 || Number(limit) % 1 != 0) {
    message.innerHTML = "Enter a valid stock alert number.";
    message.className = "error";
  } else {
    message.innerHTML = "Threshold is valid.";
    message.className = "message";
  }
  return false;
}

// Manage Products Page
function searchProduct() {
  var word = document.getElementById("search").value.toLowerCase();
  var category = document.getElementById("filter").value;
  var table = document.getElementById("productTable");
  var rows = table.getElementsByTagName("tr");

  for (var i = 1; i < rows.length; i++) {
    var cells = rows[i].getElementsByTagName("td");
    var details = rows[i].innerText.toLowerCase();
    var productCategory = cells[3].innerHTML;

    if (
      details.indexOf(word) != -1 &&
      (category == "" || category == productCategory)
    ) {
      rows[i].style.display = "";
    } else {
      rows[i].style.display = "none";
    }
  }
}

function deleteProduct(button) {
  if (confirm("Delete this product?")) {
    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
    document.getElementById("tableMessage").innerHTML = "Product deleted.";
  }
}

// Stock Page
function updateStock(button) {
  var row = button.parentNode.parentNode;
  var inputs = row.getElementsByTagName("input");
  var quantity = inputs[0].value;
  var price = inputs[1].value;
  var message = document.getElementById("stockMessage");

  if (quantity == "" || price == "") {
    message.innerHTML = "Please enter quantity and price.";
    message.className = "error";
  } else if (
    Number(quantity) < 0 ||
    Number(quantity) % 1 != 0 ||
    Number(price) <= 0
  ) {
    message.innerHTML = "Invalid quantity or price.";
    message.className = "error";
  } else {
    message.innerHTML = "Stock information is valid.";
    message.className = "message";
  }
}

// Supplier Page
function supplierValidation() {
  var name = document.getElementById("name").value;
  var person = document.getElementById("person").value;
  var phone = document.getElementById("phone").value;
  var email = document.getElementById("email").value;
  var address = document.getElementById("address").value;
  var message = document.getElementById("supplierMessage");

  if (
    name == "" ||
    person == "" ||
    phone == "" ||
    email == "" ||
    address == ""
  ) {
    message.innerHTML = "Please fill in all fields.";
    message.className = "error";
  } else if (
    phone.length != 11 ||
    isNaN(phone) ||
    phone.substring(0, 2) != "01"
  ) {
    message.innerHTML = "Enter a valid 11-digit Bangladesh phone number.";
    message.className = "error";
  } else if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
    message.innerHTML = "Enter a valid email address.";
    message.className = "error";
  } else {
    message.innerHTML = "Validation successful!";
    message.className = "message";
  }
  return false;
}

function deleteSupplier(button) {
  if (confirm("Delete this supplier?")) {
    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
  }
}

// Settings Page
function profileValidation() {
  var name = document.getElementById("fullName").value;
  var email = document.getElementById("email").value;
  var message = document.getElementById("profileMessage");

  if (name == "" || email == "") {
    message.innerHTML = "Name and Email are required.";
    message.className = "error";
  } else if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
    message.innerHTML = "Enter a valid email address.";
    message.className = "error";
  } else {
    message.innerHTML = "Profile information is valid.";
    message.className = "message";
  }
  return false;
}

function passwordValidation() {
  var current = document.getElementById("currentPassword").value;
  var password = document.getElementById("newPassword").value;
  var confirmPassword = document.getElementById("confirmPassword").value;
  var message = document.getElementById("passwordMessage");

  if (current == "" || password == "" || confirmPassword == "") {
    message.innerHTML = "Please fill in all password fields.";
    message.className = "error";
  } else if (current != "123") {
    message.innerHTML = "Current password is incorrect.";
    message.className = "error";
  } else if (password.length < 3) {
    message.innerHTML = "New password must contain at least 3 characters.";
    message.className = "error";
  } else if (password != confirmPassword) {
    message.innerHTML = "New passwords do not match.";
    message.className = "error";
  } else {
    message.innerHTML = "Password information is valid.";
    message.className = "message";
  }
  return false;
}
