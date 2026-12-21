function showFormMsg(msgId, text, inputIds) {
    var msgEl = document.getElementById(msgId);
    if (msgEl) {
        msgEl.textContent = text;
        msgEl.style.display = "block";
    }
    if (inputIds) {
        for (var i = 0; i < inputIds.length; i++) {
            var field = document.getElementById(inputIds[i]);
            if (field) {
                field.classList.add("input-error");
            }
        }
    }
}

function clearFormMsg(msgId, inputIds) {
    var msgEl = document.getElementById(msgId);
    if (msgEl) {
        msgEl.textContent = "";
        msgEl.style.display = "none";
    }
    if (inputIds) {
        for (var i = 0; i < inputIds.length; i++) {
            var field = document.getElementById(inputIds[i]);
            if (field) {
                field.classList.remove("input-error");
            }
        }
    }
}

function handleLogin(event) {
    clearFormMsg("loginErrorMsg", ["userid", "password"]);

    var enteredId = document.getElementById("userid").value.trim();
    var enteredPassword = document.getElementById("password").value;

    if (enteredId == "" && enteredPassword == "") {
        event.preventDefault();
        showFormMsg("loginErrorMsg", "Please enter your User ID and Password.", ["userid", "password"]);
        return false;
    }
    if (enteredId == "") {
        event.preventDefault();
        showFormMsg("loginErrorMsg", "User ID is required.", ["userid"]);
        return false;
    }
    if (enteredPassword == "") {
        event.preventDefault();
        showFormMsg("loginErrorMsg", "Password is required.", ["password"]);
        return false;
    }

    return true;
}

function togglePassword() {
    var passwordInput = document.getElementById("password");
    if (passwordInput.type == "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}

function confirmDelete(message) {
    return confirm(message || "Are you sure you want to delete this item?");
}

// ajax live search for manage products
function searchProducts() {
    var searchText = document.getElementById("searchInput").value;
    var category = document.getElementById("categorySelect").value;
    var tableBody = document.getElementById("productTableBody");

    var url = "index.php?page=manageproducts&ajax=1&search=" + encodeURIComponent(searchText) + "&category=" + encodeURIComponent(category);

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            tableBody.innerHTML = this.responseText;
        }
    };
    xhttp.open("GET", url, true);
    xhttp.send();
}
