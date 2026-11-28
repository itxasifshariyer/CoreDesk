// Login Page JavaScript

function handleLogin(event) {
  event.preventDefault();

  var role = document.getElementById("role").value;
  var userId = document.getElementById("userid").value;
  var password = document.getElementById("password").value;

  if (role == "" || userId == "" || password == "") {
    alert("Please select a role and fill in all fields.");
  } else if (role == "inventory" && userId == "INV101" && password == "123") {
    window.location.href = "dashboard.html";
  } else {
    alert("Invalid User ID or Password.");
  }
}

function togglePassword() {
  var password = document.getElementById("password");

  if (password.type == "password") {
    password.type = "text";
  } else {
    password.type = "password";
  }
}
