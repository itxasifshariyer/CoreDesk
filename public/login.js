// inline form validation

function showFormMsg(msgId, text, isSuccess, inputIds) {
var msgEl = document.getElementById(msgId);
if (msgEl) {
msgEl.textContent = text;
if (isSuccess) {
msgEl.className = "form-success-msg";
} else {
msgEl.className = "form-error-msg";
}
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
msgEl.className = "form-error-msg";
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

// login and logout

var users = {
admin: { id: "ADM101", password: "123", redirect: "index.php?page=dashboard" },
customer: {
id: "CUST101",
password: "123",
redirect: "customer.dashboard.html",
},
salesperson: {
id: "SALES101",
password: "123",
redirect: "Sales-dashboard.html",
},
inventory: {
id: "INV101",
password: "123",
redirect: "inventory.dashboard.html",
},
};

function handleLogin(event) {
clearFormMsg("loginErrorMsg", ["userid", "password"]);

var enteredId = document.getElementById("userid").value.trim();
var enteredPassword = document.getElementById("password").value;

if (enteredId === "" && enteredPassword === "") {
event.preventDefault();
showFormMsg(
"loginErrorMsg",
"Please enter your User ID and Password.",
false,
["userid", "password"]
);
return false;
}

if (enteredId === "") {
event.preventDefault();
showFormMsg("loginErrorMsg", "User ID is required.", false, [
"userid",
]);
return false;
}

if (enteredPassword === "") {
event.preventDefault();
showFormMsg(
"loginErrorMsg",
"Password is required.",
false,
["password"]
);
return false;
}

// Allow form to submit to login.php for server-side validation & session
return true;
}

function togglePassword() {
var passwordInput = document.getElementById("password");
if (passwordInput.type === "password") {
passwordInput.type = "text";
} else {
passwordInput.type = "password";
}
}

function handleLogout() {
window.location.href = "index.php?page=logout";
}

function goToAdminProfile() {
window.location.href = "index.php?page=profile";
}

// shop settings

var shopSettings = {
shopName: "CoreDesk Computer Shop",
shopEmail: "support@coredesk.com",
shopPhone: "+880 1700-000000",
shopAddress: "IDB Bhaban, Agargaon, Dhaka",
shopCurrency: "Tk",
shopTax: 5,
lowStockLimit: 5,
warrantyPeriod: 12,
lowStockAlertToggle: true,
autoInvoiceToggle: true,
};

function loadSettings() {
if (!document.getElementById("shopSettingsForm")) {
return;
}

document.getElementById("shopName").value = shopSettings.shopName;
document.getElementById("shopEmail").value = shopSettings.shopEmail;
document.getElementById("shopPhone").value = shopSettings.shopPhone;
document.getElementById("shopAddress").value = shopSettings.shopAddress;
document.getElementById("shopCurrency").value = shopSettings.shopCurrency;
document.getElementById("shopTax").value = shopSettings.shopTax;

document.getElementById("lowStockLimit").value = shopSettings.lowStockLimit;
document.getElementById("warrantyPeriod").value = shopSettings.warrantyPeriod;
document.getElementById("lowStockAlertToggle").checked =
shopSettings.lowStockAlertToggle;
document.getElementById("autoInvoiceToggle").checked =
shopSettings.autoInvoiceToggle;
}

function saveShopSettings(event) {
event.preventDefault();
var fields = ["shopName", "shopEmail", "shopPhone", "shopAddress", "shopTax"];
clearFormMsg("shopSettingsMsg", fields);

var nameVal = document.getElementById("shopName").value.trim();
var emailVal = document.getElementById("shopEmail").value.trim();
var phoneVal = document.getElementById("shopPhone").value.trim();
var addressVal = document.getElementById("shopAddress").value.trim();
var taxRaw = document.getElementById("shopTax").value;
var taxVal = Number(taxRaw);

if (nameVal === "") {
showFormMsg("shopSettingsMsg", "Shop Name cannot be empty.", false, [
"shopName",
]);
return;
}

if (
emailVal === "" ||
emailVal.indexOf("@") === -1 ||
emailVal.indexOf(".") === -1
) {
showFormMsg(
"shopSettingsMsg",
"Please enter a valid Support Email address.",
false,
["shopEmail"]
);
return;
}

if (phoneVal === "") {
showFormMsg("shopSettingsMsg", "Contact Phone cannot be empty.", false, [
"shopPhone",
]);
return;
}

if (addressVal === "") {
showFormMsg("shopSettingsMsg", "Shop Address cannot be empty.", false, [
"shopAddress",
]);
return;
}

if (taxRaw === "" || isNaN(taxVal) || taxVal < 0 || taxVal > 100) {
showFormMsg(
"shopSettingsMsg",
"Default VAT / Tax must be between 0% and 100%.",
false,
["shopTax"]
);
return;
}

shopSettings.shopName = nameVal;
shopSettings.shopEmail = emailVal;
shopSettings.shopPhone = phoneVal;
shopSettings.shopAddress = addressVal;
shopSettings.shopCurrency = document.getElementById("shopCurrency").value;
shopSettings.shopTax = taxVal;

showFormMsg("shopSettingsMsg", "Shop information saved successfully!", true);
}

function savePreferences(event) {
event.preventDefault();
clearFormMsg("prefSettingsMsg", ["lowStockLimit", "warrantyPeriod"]);

var limitRaw = document.getElementById("lowStockLimit").value;
var warrantyRaw = document.getElementById("warrantyPeriod").value;
var limitVal = Number(limitRaw);
var warrantyVal = Number(warrantyRaw);

if (limitRaw === "" || isNaN(limitVal) || limitVal < 1 || limitVal > 50) {
showFormMsg(
"prefSettingsMsg",
"Low Stock Alert Threshold must be between 1 and 50 units.",
false,
["lowStockLimit"]
);
return;
}

if (
warrantyRaw === "" ||
isNaN(warrantyVal) ||
warrantyVal < 0 ||
warrantyVal > 60
) {
showFormMsg(
"prefSettingsMsg",
"Default Component Warranty must be between 0 and 60 months.",
false,
["warrantyPeriod"]
);
return;
}

shopSettings.lowStockLimit = limitVal;
shopSettings.warrantyPeriod = warrantyVal;
shopSettings.lowStockAlertToggle = document.getElementById(
"lowStockAlertToggle"
).checked;
shopSettings.autoInvoiceToggle =
document.getElementById("autoInvoiceToggle").checked;

showFormMsg("prefSettingsMsg", "Inventory & system preferences saved!", true);
}

function updateAdminPassword(event) {
event.preventDefault();
clearFormMsg("securitySettingsMsg", [
"currentPassword",
"newPassword",
"confirmPassword",
]);

var currentPass = document.getElementById("currentPassword").value;
var newPass = document.getElementById("newPassword").value;
var confirmPass = document.getElementById("confirmPassword").value;

if (currentPass === "") {
showFormMsg(
"securitySettingsMsg",
"Please enter your current password.",
false,
["currentPassword"]
);
return;
}

if (currentPass !== users.admin.password) {
showFormMsg(
"securitySettingsMsg",
"Current password is incorrect!",
false,
["currentPassword"]
);
return;
}

if (newPass.length < 3) {
showFormMsg(
"securitySettingsMsg",
"New password must be at least 3 characters long.",
false,
["newPassword"]
);
return;
}

if (newPass !== confirmPass) {
showFormMsg(
"securitySettingsMsg",
"New password and confirm password do not match!",
false,
["newPassword", "confirmPassword"]
);
return;
}

users.admin.password = newPass;

document.getElementById("currentPassword").value = "";
document.getElementById("newPassword").value = "";
document.getElementById("confirmPassword").value = "";

showFormMsg(
"securitySettingsMsg",
"Admin password updated for this session!",
true
);
}

function resetAllData() {
var ok = confirm("Are you sure you want to reset all data back to default?");
if (ok) {
window.location.reload();
}
}

// MANAGE EMPLOYEES

var employees = [
{
id: "EMP101",
name: "Rahim Ahmed",
position: "Senior Technician",
status: "Active",
},
{
id: "EMP102",
name: "Nusrat Jahan",
position: "Sales Manager",
status: "Active",
},
{
id: "EMP103",
name: "Tanvir Hasan",
position: "Inventory Specialist",
status: "On Leave",
},
{
id: "EMP104",
name: "Karim Ullah",
position: "Junior Technician",
status: "Inactive",
},
];
var nextEmpNumber = 105;

function renderEmployees(filterText) {
var tbody = document.getElementById("employeeTableBody");
var countLabel = document.getElementById("empCount");

if (!tbody) {
return;
}

if (!filterText) {
filterText = "";
}

tbody.innerHTML = "";
var search = filterText.toLowerCase();
var count = 0;

for (var i = 0; i < employees.length; i++) {
var emp = employees[i];

var match =
emp.id.toLowerCase().indexOf(search) !== -1 ||
emp.name.toLowerCase().indexOf(search) !== -1 ||
emp.position.toLowerCase().indexOf(search) !== -1 ||
emp.status.toLowerCase().indexOf(search) !== -1;

if (match) {
count++;

var statusClass = "status-inactive";
if (emp.status === "Active") {
statusClass = "status-active";
} else if (emp.status === "On Leave") {
statusClass = "status-leave";
}

var posOptions = [
"Senior Technician",
"Junior Technician",
"Sales Manager",
"Salesperson",
"Inventory Specialist",
];
var posHtml = "";
for (var j = 0; j < posOptions.length; j++) {
var sel = emp.position === posOptions[j] ? "selected" : "";
posHtml +=
'<option value="' +
posOptions[j] +
'" ' +
sel +
">" +
posOptions[j] +
"</option>";
}

var statusOptions = ["Active", "On Leave", "Inactive"];
var statusHtml = "";
for (var k = 0; k < statusOptions.length; k++) {
var sel2 = emp.status === statusOptions[k] ? "selected" : "";
statusHtml +=
'<option value="' +
statusOptions[k] +
'" ' +
sel2 +
">" +
statusOptions[k] +
"</option>";
}

var row = document.createElement("tr");
row.innerHTML =
"<td>" +
emp.id +
"</td>" +
"<td>" +
emp.name +
"</td>" +
'<td><select class="inline-select" onchange="updateEmployeePosition(\'' +
emp.id +
"', this.value)\">" +
posHtml +
"</select></td>" +
'<td><select class="inline-select ' +
statusClass +
'" onchange="updateEmployeeStatus(\'' +
emp.id +
"', this.value)\">" +
statusHtml +
"</select></td>" +
'<td><button type="button" class="delete-btn" onclick="deleteEmployee(\'' +
emp.id +
"')\">Delete</button></td>";

tbody.appendChild(row);
}
}

if (count === 0) {
tbody.innerHTML =
'<tr><td colspan="5" style="text-align:center; color:#a99bc4;">No employees found.</td></tr>';
}

if (countLabel) {
countLabel.textContent = "Total: " + count + " Employee(s)";
}
}

function addEmployee(event) {
event.preventDefault();
clearFormMsg("empFormMsg", ["empName"]);

var nameInput = document.getElementById("empName");
var positionInput = document.getElementById("empPosition");
var statusInput = document.getElementById("empStatus");
var empNameVal = nameInput.value.trim();

if (empNameVal === "") {
showFormMsg("empFormMsg", "Please enter the employee's full name.", false, [
"empName",
]);
return;
}

if (empNameVal.length < 3) {
showFormMsg(
"empFormMsg",
"Employee name must be at least 3 characters long.",
false,
["empName"]
);
return;
}

var newEmp = {
id: "EMP" + nextEmpNumber,
name: empNameVal,
position: positionInput.value,
status: statusInput.value,
};

nextEmpNumber++;
employees.push(newEmp);
nameInput.value = "";
filterEmployees();
}

function validateEmployeeDual(event) {
clearFormMsg("empFormMsg", ["empName"]);

var empNameVal = document.getElementById("empName").value.trim();

if (empNameVal === "") {
event.preventDefault();
showFormMsg(
"empFormMsg",
"Please enter the employee's full name.",
false,
["empName"]
);
return false;
}

// Let PHP validate length/role and process the POST request
return true;
}

function updateEmployeePosition(id, newPosition) {
for (var i = 0; i < employees.length; i++) {
if (employees[i].id === id) {
employees[i].position = newPosition;
break;
}
}
}

function updateEmployeeStatus(id, newStatus) {
for (var i = 0; i < employees.length; i++) {
if (employees[i].id === id) {
employees[i].status = newStatus;
break;
}
}
filterEmployees();
}

function deleteEmployee(id) {
if (confirm("Are you sure you want to remove employee " + id + "?")) {
var updatedList = [];
for (var i = 0; i < employees.length; i++) {
if (employees[i].id !== id) {
updatedList.push(employees[i]);
}
}
employees = updatedList;
filterEmployees();
}
}

function filterEmployees() {
var searchInput = document.getElementById("empSearch");
var text = searchInput ? searchInput.value : "";
renderEmployees(text);
}

// customers

var customerRecords = [
{
id: "CUST101",
name: "Arif Hossain",
email: "arif.h@example.com",
phone: "01711-223344",
tier: "VIP",
orders: 8,
status: "Active",
},
{
id: "CUST102",
name: "Farhana Akter",
email: "farhana.a@example.com",
phone: "01812-334455",
tier: "Regular",
orders: 3,
status: "Active",
},
{
id: "CUST103",
name: "TechNova Solutions",
email: "orders@technova.bd",
phone: "01913-445566",
tier: "Corporate",
orders: 15,
status: "Active",
},
{
id: "CUST104",
name: "Mehedi Hasan",
email: "mehedi.h@example.com",
phone: "01614-556677",
tier: "Regular",
orders: 1,
status: "Inactive",
},
];
var nextCustNumber = 105;

function renderCustomers() {
var tbody = document.getElementById("customerTableBody");
if (!tbody) {
return;
}

var search = document.getElementById("custSearch")
? document.getElementById("custSearch").value.toLowerCase()
: "";
var tierFilter = document.getElementById("custTierFilter")
? document.getElementById("custTierFilter").value
: "All";
var statusFilter = document.getElementById("custStatusFilter")
? document.getElementById("custStatusFilter").value
: "All";

tbody.innerHTML = "";
var totalCount = 0;
var activeCount = 0;
var vipCount = 0;

for (var i = 0; i < customerRecords.length; i++) {
var cust = customerRecords[i];

var matchSearch =
cust.id.toLowerCase().indexOf(search) !== -1 ||
cust.name.toLowerCase().indexOf(search) !== -1 ||
cust.email.toLowerCase().indexOf(search) !== -1 ||
cust.phone.toLowerCase().indexOf(search) !== -1;

var matchTier = tierFilter === "All" || cust.tier === tierFilter;
var matchStatus = statusFilter === "All" || cust.status === statusFilter;

if (matchSearch && matchTier && matchStatus) {
totalCount++;
if (cust.status === "Active") {
activeCount++;
}
if (cust.tier === "VIP") {
vipCount++;
}

var statusClass = "status-inactive";
if (cust.status === "Active") {
statusClass = "status-active";
} else if (cust.status === "Inactive") {
statusClass = "status-leave";
}

var tiers = ["Regular", "VIP", "Corporate"];
var tierHtml = "";
for (var j = 0; j < tiers.length; j++) {
var sel = cust.tier === tiers[j] ? "selected" : "";
tierHtml +=
'<option value="' +
tiers[j] +
'" ' +
sel +
">" +
tiers[j] +
"</option>";
}

var statuses = ["Active", "Inactive", "Blocked"];
var statusHtml = "";
for (var k = 0; k < statuses.length; k++) {
var sel2 = cust.status === statuses[k] ? "selected" : "";
statusHtml +=
'<option value="' +
statuses[k] +
'" ' +
sel2 +
">" +
statuses[k] +
"</option>";
}

var row = document.createElement("tr");
row.innerHTML =
"<td>" +
cust.id +
"</td>" +
"<td>" +
cust.name +
"</td>" +
"<td>" +
cust.email +
"</td>" +
"<td>" +
cust.phone +
"</td>" +
'<td><select class="inline-select" onchange="updateCustomerTier(\'' +
cust.id +
"', this.value)\">" +
tierHtml +
"</select></td>" +
"<td>" +
cust.orders +
"</td>" +
'<td><select class="inline-select ' +
statusClass +
'" onchange="updateCustomerStatus(\'' +
cust.id +
"', this.value)\">" +
statusHtml +
"</select></td>" +
'<td><button type="button" class="delete-btn" onclick="deleteCustomer(\'' +
cust.id +
"')\">Delete</button></td>";

tbody.appendChild(row);
}
}

if (totalCount === 0) {
tbody.innerHTML =
'<tr><td colspan="8" style="text-align:center; color:#a99bc4;">No customers found.</td></tr>';
}

document.getElementById("custTotalCount").textContent = totalCount + " Users";
document.getElementById("custActiveCount").textContent =
activeCount + " Active";
document.getElementById("custVipCount").textContent = vipCount + " VIPs";
}

function addCustomer(event) {
event.preventDefault();
clearFormMsg("custFormMsg", ["custName", "custEmail", "custPhone"]);

var custNameVal = document.getElementById("custName").value.trim();
var custEmailVal = document.getElementById("custEmail").value.trim();
var custPhoneVal = document.getElementById("custPhone").value.trim();

if (custNameVal === "") {
showFormMsg(
"custFormMsg",
"Please enter the customer's full name.",
false,
["custName"]
);
return;
}

if (
custEmailVal === "" ||
custEmailVal.indexOf("@") === -1 ||
custEmailVal.indexOf(".") === -1
) {
showFormMsg(
"custFormMsg",
"Please enter a valid email address (e.g. name@example.com).",
false,
["custEmail"]
);
return;
}

if (custPhoneVal === "" || custPhoneVal.length < 7) {
showFormMsg(
"custFormMsg",
"Please enter a valid phone number (at least 7 digits).",
false,
["custPhone"]
);
return;
}

var newCust = {
id: "CUST" + nextCustNumber,
name: custNameVal,
email: custEmailVal,
phone: custPhoneVal,
tier: document.getElementById("custTier").value,
orders: 0,
status: document.getElementById("custStatus").value,
};

nextCustNumber++;
customerRecords.unshift(newCust);

document.getElementById("custName").value = "";
document.getElementById("custEmail").value = "";
document.getElementById("custPhone").value = "";

renderCustomers();
}

function updateCustomerTier(id, newTier) {
for (var i = 0; i < customerRecords.length; i++) {
if (customerRecords[i].id === id) {
customerRecords[i].tier = newTier;
break;
}
}
renderCustomers();
}

function updateCustomerStatus(id, newStatus) {
for (var i = 0; i < customerRecords.length; i++) {
if (customerRecords[i].id === id) {
customerRecords[i].status = newStatus;
break;
}
}
renderCustomers();
}

function deleteCustomer(id) {
if (confirm("Are you sure you want to delete customer " + id + "?")) {
var updatedList = [];
for (var i = 0; i < customerRecords.length; i++) {
if (customerRecords[i].id !== id) {
updatedList.push(customerRecords[i]);
}
}
customerRecords = updatedList;
renderCustomers();
}
}

function filterCustomers() {
renderCustomers();
}

// SALES REPORTS

var salesRecords = [
{
id: "ORD1001",
date: "2026-11-18",
customer: "Arif Hossain",
product: "NVIDIA RTX 4070 GPU",
category: "Graphics Card",
qty: 1,
amount: 72000,
status: "Paid",
},
{
id: "ORD1002",
date: "2026-11-18",
customer: "Farhana Akter",
product: "DDR5 32GB RAM Kit",
category: "Memory",
qty: 2,
amount: 28000,
status: "Paid",
},
{
id: "ORD1003",
date: "2026-11-19",
customer: "Sabbir Rahman",
product: "AMD Ryzen 7 7800X3D",
category: "Processor",
qty: 1,
amount: 46500,
status: "Pending",
},
{
id: "ORD1004",
date: "2026-11-19",
customer: "Mehedi Hasan",
product: "Samsung 990 Pro 2TB SSD",
category: "Storage",
qty: 1,
amount: 21000,
status: "Refunded",
},
];
var nextOrderNumber = 1005;

function renderSales() {
var tbody = document.getElementById("salesTableBody");
if (!tbody) {
return;
}

var currency = shopSettings.shopCurrency || "Tk";
var search = document.getElementById("salesSearch")
? document.getElementById("salesSearch").value.toLowerCase()
: "";
var catFilter = document.getElementById("salesCategoryFilter")
? document.getElementById("salesCategoryFilter").value
: "All";
var statusFilter = document.getElementById("salesStatusFilter")
? document.getElementById("salesStatusFilter").value
: "All";

tbody.innerHTML = "";
var totalRev = 0;
var totalUnits = 0;
var orderCount = 0;

for (var i = 0; i < salesRecords.length; i++) {
var sale = salesRecords[i];

var matchSearch =
sale.id.toLowerCase().indexOf(search) !== -1 ||
sale.customer.toLowerCase().indexOf(search) !== -1 ||
sale.product.toLowerCase().indexOf(search) !== -1;

var matchCat = catFilter === "All" || sale.category === catFilter;
var matchStatus = statusFilter === "All" || sale.status === statusFilter;

if (matchSearch && matchCat && matchStatus) {
orderCount++;

if (sale.status !== "Refunded") {
totalRev += Number(sale.amount);
totalUnits += Number(sale.qty);
}

var statusClass = "status-inactive";
if (sale.status === "Paid") {
statusClass = "status-active";
} else if (sale.status === "Pending") {
statusClass = "status-leave";
}

var statuses = ["Paid", "Pending", "Refunded"];
var statusHtml = "";
for (var j = 0; j < statuses.length; j++) {
var sel = sale.status === statuses[j] ? "selected" : "";
statusHtml +=
'<option value="' +
statuses[j] +
'" ' +
sel +
">" +
statuses[j] +
"</option>";
}

var row = document.createElement("tr");
row.innerHTML =
"<td>" +
sale.id +
"</td>" +
"<td>" +
sale.date +
"</td>" +
"<td>" +
sale.customer +
"</td>" +
"<td>" +
sale.product +
"</td>" +
"<td>" +
sale.category +
"</td>" +
"<td>" +
sale.qty +
"</td>" +
"<td>" +
currency +
" " +
Number(sale.amount).toFixed(2) +
"</td>" +
'<td><select class="inline-select ' +
statusClass +
'" onchange="updateSaleStatus(\'' +
sale.id +
"', this.value)\">" +
statusHtml +
"</select></td>" +
'<td><button type="button" class="delete-btn" onclick="deleteSale(\'' +
sale.id +
"')\">Delete</button></td>";

tbody.appendChild(row);
}
}

if (orderCount === 0) {
tbody.innerHTML =
'<tr><td colspan="9" style="text-align:center; color:#a99bc4;">No sales records found.</td></tr>';
}

document.getElementById("totalRevenue").textContent =
currency + " " + totalRev.toFixed(2);
document.getElementById("totalTransactions").textContent =
orderCount + " Orders";
document.getElementById("totalUnitsSold").textContent = totalUnits + " Units";
}

function addSale(event) {
event.preventDefault();
clearFormMsg("salesFormMsg", [
"saleCustomer",
"saleProduct",
"saleQty",
"saleAmount",
]);

var customerVal = document.getElementById("saleCustomer").value.trim();
var productVal = document.getElementById("saleProduct").value.trim();
var qtyRaw = document.getElementById("saleQty").value;
var amountRaw = document.getElementById("saleAmount").value;
var qtyVal = Number(qtyRaw);
var amountVal = Number(amountRaw);

if (customerVal === "") {
showFormMsg("salesFormMsg", "Please enter the Customer Name.", false, [
"saleCustomer",
]);
return;
}

if (productVal === "") {
showFormMsg("salesFormMsg", "Please enter the Product Name.", false, [
"saleProduct",
]);
return;
}

if (qtyRaw === "" || isNaN(qtyVal) || qtyVal < 1) {
showFormMsg("salesFormMsg", "Quantity must be at least 1.", false, [
"saleQty",
]);
return;
}

if (amountRaw === "" || isNaN(amountVal) || amountVal <= 0) {
showFormMsg("salesFormMsg", "Total amount must be greater than 0.", false, [
"saleAmount",
]);
return;
}

var today = new Date().toISOString().split("T")[0];

var newSale = {
id: "ORD" + nextOrderNumber,
date: today,
customer: customerVal,
product: productVal,
category: document.getElementById("saleCategory").value,
qty: qtyVal,
amount: amountVal,
status: document.getElementById("saleStatus").value,
};

nextOrderNumber++;
salesRecords.unshift(newSale);

document.getElementById("saleCustomer").value = "";
document.getElementById("saleProduct").value = "";
document.getElementById("saleQty").value = "1";
document.getElementById("saleAmount").value = "";

renderSales();
}

function updateSaleStatus(id, newStatus) {
for (var i = 0; i < salesRecords.length; i++) {
if (salesRecords[i].id === id) {
salesRecords[i].status = newStatus;
break;
}
}
renderSales();
}

function deleteSale(id) {
if (confirm("Are you sure you want to delete order " + id + "?")) {
var updatedList = [];
for (var i = 0; i < salesRecords.length; i++) {
if (salesRecords[i].id !== id) {
updatedList.push(salesRecords[i]);
}
}
salesRecords = updatedList;
renderSales();
}
}

function filterSales() {
renderSales();
}

// PRODUCT REPORTS

var productRecords = [
{
id: "PRD101",
name: "NVIDIA RTX 4070 12GB",
brand: "ASUS",
category: "Graphics Card",
price: 72000,
stock: 2,
},
{
id: "PRD102",
name: "Ryzen 7 7800X3D",
brand: "AMD",
category: "Processor",
price: 46500,
stock: 12,
},
{
id: "PRD103",
name: "Vengeance DDR5 32GB (2x16GB)",
brand: "Corsair",
category: "RAM",
price: 14000,
stock: 3,
},
{
id: "PRD104",
name: "990 Pro 2TB NVMe SSD",
brand: "Samsung",
category: "SSD / Storage",
price: 21000,
stock: 18,
},
{
id: "PRD105",
name: "MAG B650 Tomahawk WiFi",
brand: "MSI",
category: "Motherboard",
price: 28500,
stock: 9,
},
{
id: "PRD106",
name: "RM850e 850W 80+ Gold",
brand: "Corsair",
category: "Power Supply",
price: 15500,
stock: 0,
},
];
var nextProdNumber = 107;

function getStockStatus(stock) {
var limit = Number(shopSettings.lowStockLimit) || 5;
if (stock <= 0) {
return "Out of Stock";
}
if (stock <= limit) {
return "Low Stock";
}
return "In Stock";
}

function renderProducts() {
var tbody = document.getElementById("productTableBody");
if (!tbody) {
return;
}

var currency = shopSettings.shopCurrency || "Tk";
var limit = Number(shopSettings.lowStockLimit) || 5;
var search = document.getElementById("prodSearch")
? document.getElementById("prodSearch").value.toLowerCase()
: "";
var catFilter = document.getElementById("prodCategoryFilter")
? document.getElementById("prodCategoryFilter").value
: "All";
var stockFilter = document.getElementById("prodStockFilter")
? document.getElementById("prodStockFilter").value
: "All";

tbody.innerHTML = "";
var totalUnits = 0;
var lowStockAlerts = 0;
var totalValue = 0;
var itemCount = 0;

for (var i = 0; i < productRecords.length; i++) {
var prod = productRecords[i];
var status = getStockStatus(prod.stock);

var matchSearch =
prod.id.toLowerCase().indexOf(search) !== -1 ||
prod.name.toLowerCase().indexOf(search) !== -1 ||
prod.brand.toLowerCase().indexOf(search) !== -1;

var matchCat = catFilter === "All" || prod.category === catFilter;
var matchStock = stockFilter === "All" || status === stockFilter;

if (matchSearch && matchCat && matchStock) {
itemCount++;
totalUnits += Number(prod.stock);
totalValue += Number(prod.price) * Number(prod.stock);

if (prod.stock <= limit) {
lowStockAlerts++;
}

var statusClass = "status-inactive";
if (status === "In Stock") {
statusClass = "status-active";
} else if (status === "Low Stock") {
statusClass = "status-leave";
}

var row = document.createElement("tr");
row.innerHTML =
"<td>" +
prod.id +
"</td>" +
"<td>" +
prod.name +
"</td>" +
"<td>" +
prod.brand +
"</td>" +
"<td>" +
prod.category +
"</td>" +
"<td>" +
currency +
" " +
Number(prod.price).toFixed(2) +
"</td>" +
'<td><div class="stock-control">' +
'<button type="button" class="qty-btn" onclick="adjustProductStock(\'' +
prod.id +
"', -1)\">-</button>" +
"<span>" +
prod.stock +
"</span>" +
'<button type="button" class="qty-btn" onclick="adjustProductStock(\'' +
prod.id +
"', 1)\">+</button>" +
"</div></td>" +
'<td class="' +
statusClass +
'">' +
status +
"</td>" +
'<td><button type="button" class="delete-btn" onclick="deleteProduct(\'' +
prod.id +
"')\">Delete</button></td>";

tbody.appendChild(row);
}
}

if (itemCount === 0) {
tbody.innerHTML =
'<tr><td colspan="8" style="text-align:center; color:#a99bc4;">No products found.</td></tr>';
}

document.getElementById("prodTotalUnits").textContent = totalUnits + " Units";
document.getElementById("prodTotalCount").textContent = itemCount + " Items";
document.getElementById("prodLowStock").textContent =
lowStockAlerts + " Alerts";
document.getElementById("prodTotalValue").textContent =
currency + " " + totalValue.toFixed(2);
}

function addProduct(event) {
event.preventDefault();
clearFormMsg("prodFormMsg", [
"prodName",
"prodBrand",
"prodPrice",
"prodStock",
]);

var prodNameVal = document.getElementById("prodName").value.trim();
var prodBrandVal = document.getElementById("prodBrand").value.trim();
var priceRaw = document.getElementById("prodPrice").value;
var stockRaw = document.getElementById("prodStock").value;
var priceVal = Number(priceRaw);
var stockVal = Number(stockRaw);

if (prodNameVal === "") {
showFormMsg("prodFormMsg", "Please enter the Product Name.", false, [
"prodName",
]);
return;
}

if (prodBrandVal === "") {
showFormMsg("prodFormMsg", "Please enter the Brand Name.", false, [
"prodBrand",
]);
return;
}

if (priceRaw === "" || isNaN(priceVal) || priceVal < 1) {
showFormMsg("prodFormMsg", "Unit price must be at least 1.", false, [
"prodPrice",
]);
return;
}

if (stockRaw === "" || isNaN(stockVal) || stockVal < 0) {
showFormMsg("prodFormMsg", "Stock quantity must be 0 or more.", false, [
"prodStock",
]);
return;
}

var newProd = {
id: "PRD" + nextProdNumber,
name: prodNameVal,
brand: prodBrandVal,
category: document.getElementById("prodCategory").value,
price: priceVal,
stock: stockVal,
};

nextProdNumber++;
productRecords.unshift(newProd);

document.getElementById("prodName").value = "";
document.getElementById("prodBrand").value = "";
document.getElementById("prodPrice").value = "";
document.getElementById("prodStock").value = "";

renderProducts();
}

function adjustProductStock(id, change) {
for (var i = 0; i < productRecords.length; i++) {
if (productRecords[i].id === id) {
var updated = productRecords[i].stock + change;
if (updated < 0) {
updated = 0;
}
productRecords[i].stock = updated;
break;
}
}
renderProducts();
}

function deleteProduct(id) {
if (confirm("Are you sure you want to delete product " + id + "?")) {
var updatedList = [];
for (var i = 0; i < productRecords.length; i++) {
if (productRecords[i].id !== id) {
updatedList.push(productRecords[i]);
}
}
productRecords = updatedList;
renderProducts();
}
}

function filterProducts() {
renderProducts();
}

// ADMIN USER PROFILE

var adminProfile = {
id: "ADM101",
fullName: "Asif Shariyer",
role: "System Administrator",
email: "asif.admin@coredesk.com",
phone: "01711-000101",
branch: "Management - Agargaon Branch",
joined: "2025-01-15",
status: "Active",
};

function loadAdminProfile() {
if (!document.getElementById("adminProfileForm")) {
return;
}

document.getElementById("profAdminId").value = adminProfile.id;
document.getElementById("profFullName").value = adminProfile.fullName;
document.getElementById("profRole").value = adminProfile.role;
document.getElementById("profEmail").value = adminProfile.email;
document.getElementById("profPhone").value = adminProfile.phone;
document.getElementById("profBranch").value = adminProfile.branch;
document.getElementById("profJoined").value = adminProfile.joined;
document.getElementById("profStatus").value = adminProfile.status;
document.getElementById("profileDisplayName").textContent =
adminProfile.fullName;
}

function saveAdminProfile(event) {
event.preventDefault();
clearFormMsg("profileFormMsg", ["profFullName", "profEmail", "profPhone"]);

var fullNameVal = document.getElementById("profFullName").value.trim();
var emailVal = document.getElementById("profEmail").value.trim();
var phoneVal = document.getElementById("profPhone").value.trim();

if (fullNameVal === "" || fullNameVal.length < 3) {
showFormMsg(
"profileFormMsg",
"Full Name must be at least 3 characters long.",
false,
["profFullName"]
);
return;
}

if (
emailVal === "" ||
emailVal.indexOf("@") === -1 ||
emailVal.indexOf(".") === -1
) {
showFormMsg(
"profileFormMsg",
"Please enter a valid Email Address.",
false,
["profEmail"]
);
return;
}

if (phoneVal === "" || phoneVal.length < 7) {
showFormMsg(
"profileFormMsg",
"Please enter a valid Phone Number.",
false,
["profPhone"]
);
return;
}

adminProfile.fullName = fullNameVal;
adminProfile.email = emailVal;
adminProfile.phone = phoneVal;
adminProfile.branch = document.getElementById("profBranch").value;

document.getElementById("profileDisplayName").textContent =
adminProfile.fullName;
var headerName = document.getElementById("headerAdminName");
if (headerName) {
headerName.textContent =
adminProfile.fullName + " (" + adminProfile.id + ")";
}

showFormMsg("profileFormMsg", "Admin profile updated successfully!", true);
}

// DUAL VALIDATION HANDLERS FOR PHP PAGES

function validateProductDual(event) {
clearFormMsg("prodFormMsg", ["prodName", "prodBrand", "prodPrice", "prodStock"]);

var prodNameVal = document.getElementById("prodName").value.trim();
var prodBrandVal = document.getElementById("prodBrand").value.trim();
var priceRaw = document.getElementById("prodPrice").value;
var stockRaw = document.getElementById("prodStock").value;

if (prodNameVal === "") {
event.preventDefault();
showFormMsg("prodFormMsg", "Please enter the Product Name.", false, ["prodName"]);
return false;
}

if (prodBrandVal === "") {
event.preventDefault();
showFormMsg("prodFormMsg", "Please enter the Brand Name.", false, ["prodBrand"]);
return false;
}

if (priceRaw === "") {
event.preventDefault();
showFormMsg("prodFormMsg", "Please enter the Unit Price.", false, ["prodPrice"]);
return false;
}

if (stockRaw === "") {
event.preventDefault();
showFormMsg("prodFormMsg", "Please enter the Stock Quantity.", false, ["prodStock"]);
return false;
}

return true;
}

function validateSaleDual(event) {
clearFormMsg("salesFormMsg", ["saleCustomer", "saleProduct", "saleQty", "saleAmount"]);

var customerVal = document.getElementById("saleCustomer").value.trim();
var productVal = document.getElementById("saleProduct").value.trim();
var qtyRaw = document.getElementById("saleQty").value;
var amountRaw = document.getElementById("saleAmount").value;

if (customerVal === "") {
event.preventDefault();
showFormMsg("salesFormMsg", "Please enter the Customer Name.", false, ["saleCustomer"]);
return false;
}

if (productVal === "") {
event.preventDefault();
showFormMsg("salesFormMsg", "Please enter the Product Name.", false, ["saleProduct"]);
return false;
}

if (qtyRaw === "" || Number(qtyRaw) < 1) {
event.preventDefault();
showFormMsg("salesFormMsg", "Quantity must be at least 1.", false, ["saleQty"]);
return false;
}

if (amountRaw === "") {
event.preventDefault();
showFormMsg("salesFormMsg", "Please enter the Total Amount.", false, ["saleAmount"]);
return false;
}

return true;
}

function validateCustomerDual(event) {
clearFormMsg("custFormMsg", ["custName", "custEmail", "custPhone"]);

var custNameVal = document.getElementById("custName").value.trim();
var custEmailVal = document.getElementById("custEmail").value.trim();
var custPhoneVal = document.getElementById("custPhone").value.trim();

if (custNameVal === "") {
event.preventDefault();
showFormMsg("custFormMsg", "Please enter the customer's full name.", false, ["custName"]);
return false;
}

if (custEmailVal === "") {
event.preventDefault();
showFormMsg("custFormMsg", "Please enter the customer's email address.", false, ["custEmail"]);
return false;
}

if (custPhoneVal === "") {
event.preventDefault();
showFormMsg("custFormMsg", "Please enter the customer's phone number.", false, ["custPhone"]);
return false;
}

return true;
}

function validateShopSettingsDual(event) {
var fields = ["shopName", "shopEmail", "shopPhone", "shopAddress", "shopTax"];
clearFormMsg("shopSettingsMsg", fields);

var nameVal = document.getElementById("shopName").value.trim();
var emailVal = document.getElementById("shopEmail").value.trim();
var phoneVal = document.getElementById("shopPhone").value.trim();
var addressVal = document.getElementById("shopAddress").value.trim();
var taxRaw = document.getElementById("shopTax").value;

if (nameVal === "") {
event.preventDefault();
showFormMsg("shopSettingsMsg", "Shop Name cannot be empty.", false, ["shopName"]);
return false;
}

if (emailVal === "") {
event.preventDefault();
showFormMsg("shopSettingsMsg", "Support Email cannot be empty.", false, ["shopEmail"]);
return false;
}

if (phoneVal === "") {
event.preventDefault();
showFormMsg("shopSettingsMsg", "Contact Phone cannot be empty.", false, ["shopPhone"]);
return false;
}

if (addressVal === "") {
event.preventDefault();
showFormMsg("shopSettingsMsg", "Shop Address cannot be empty.", false, ["shopAddress"]);
return false;
}

if (taxRaw === "") {
event.preventDefault();
showFormMsg("shopSettingsMsg", "Default VAT / Tax cannot be empty.", false, ["shopTax"]);
return false;
}

return true;
}

function validatePreferencesDual(event) {
clearFormMsg("prefSettingsMsg", ["lowStockLimit", "warrantyPeriod"]);

var limitRaw = document.getElementById("lowStockLimit").value;
var warrantyRaw = document.getElementById("warrantyPeriod").value;

if (limitRaw === "") {
event.preventDefault();
showFormMsg("prefSettingsMsg", "Low Stock Threshold is required.", false, ["lowStockLimit"]);
return false;
}

if (warrantyRaw === "") {
event.preventDefault();
showFormMsg("prefSettingsMsg", "Warranty Period is required.", false, ["warrantyPeriod"]);
return false;
}

return true;
}

function validatePasswordDual(event) {
clearFormMsg("securitySettingsMsg", ["currentPassword", "newPassword", "confirmPassword"]);

var currentPass = document.getElementById("currentPassword").value;
var newPass = document.getElementById("newPassword").value;
var confirmPass = document.getElementById("confirmPassword").value;

if (currentPass === "") {
event.preventDefault();
showFormMsg("securitySettingsMsg", "Please enter your current password.", false, ["currentPassword"]);
return false;
}

if (newPass === "") {
event.preventDefault();
showFormMsg("securitySettingsMsg", "Please enter a new password.", false, ["newPassword"]);
return false;
}

if (confirmPass === "") {
event.preventDefault();
showFormMsg("securitySettingsMsg", "Please confirm your new password.", false, ["confirmPassword"]);
return false;
}

return true;
}

function validateProfileDual(event) {
clearFormMsg("profileFormMsg", ["profFullName", "profEmail", "profPhone"]);

var fullNameVal = document.getElementById("profFullName").value.trim();
var emailVal = document.getElementById("profEmail").value.trim();
var phoneVal = document.getElementById("profPhone").value.trim();

if (fullNameVal === "") {
event.preventDefault();
showFormMsg("profileFormMsg", "Please enter your Full Name.", false, ["profFullName"]);
return false;
}

if (emailVal === "") {
event.preventDefault();
showFormMsg("profileFormMsg", "Please enter your Email Address.", false, ["profEmail"]);
return false;
}

if (phoneVal === "") {
event.preventDefault();
showFormMsg("profileFormMsg", "Please enter your Phone Number.", false, ["profPhone"]);
return false;
}

return true;
}

// PAGE STARTUP

window.onload = function () {
loadSettings();
loadAdminProfile();
renderEmployees();
renderCustomers();
renderSales();
renderProducts();
};