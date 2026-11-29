
function formatPrice(amount) {
    return amount.toFixed(2) + " Tk";
}

function today() {
    const date = new Date();
    const month = date.getMonth() + 1;
    const day = date.getDate();

    return date.getFullYear() + "-" + month + "-" + day;
}

function addRow(table, values, index) {
    const row = table.insertRow(index);

    for (let i = 0; i < values.length; i++) {
        const cell = row.insertCell();
        cell.textContent = values[i];
    }
}

const saleForm = document.getElementById("sale-form");
const historyTable = document.getElementById("sales-history-table");
const recentTable = document.getElementById("recent-sales");
const productsTable = document.getElementById("products-table");
const customersTable = document.getElementById("customers-table");

function updateTotal() {
    const productSelect = document.getElementById("product");
    const quantityInput = document.getElementById("quantity");
    const total = document.getElementById("sale-total");

    if (!productSelect || !quantityInput || !total) {
        return;
    }

    const catalogData = readCatalog();
    let selectedProduct = null;

    for (let i = 0; i < catalogData.products.length; i++) {
        if (catalogData.products[i].id === productSelect.value) {
            selectedProduct = catalogData.products[i];
            break;
        }
    }

    const units = Number(quantityInput.value);
    let amount = 0;

    if (selectedProduct && units > 0) {
        amount = selectedProduct.price * units;
    }

    total.textContent = "Total: " + formatPrice(amount);
}

function validateSale() {
    const customer = document.getElementById("customer");
    const product = document.getElementById("product");
    const quantity = document.getElementById("quantity");
    const payment = document.getElementById("payment");
    const message = document.getElementById("form-message");

    if (!customer.value) {
        message.className = "error";
        message.textContent = "Please select a customer.";
        return false;
    }

    if (!product.value) {
        message.className = "error";
        message.textContent = "Please select a product.";
        return false;
    }

    const units = Number(quantity.value);

    if (quantity.value === "" || units <= 0 || units % 1 !== 0) {
        message.className = "error";
        message.textContent = "Enter a positive whole number for quantity.";
        return false;
    }

    if (!payment.value) {
        message.className = "error";
        message.textContent = "Please select a payment method.";
        return false;
    }

    return true;
}

function saveSale() {
    const customerSelect = document.getElementById("customer");
    const productSelect = document.getElementById("product");
    const quantityInput = document.getElementById("quantity");
    const paymentSelect = document.getElementById("payment");
    const message = document.getElementById("form-message");

    const catalogData = readCatalog();
    const salesData = readSales();

    let buyer = null;
    let item = null;

    for (let i = 0; i < catalogData.customers.length; i++) {
        if (catalogData.customers[i].id === customerSelect.value) {
            buyer = catalogData.customers[i];
            break;
        }
    }

    for (let i = 0; i < catalogData.products.length; i++) {
        if (catalogData.products[i].id === productSelect.value) {
            item = catalogData.products[i];
            break;
        }
    }

    if (buyer === null || item === null) {
        message.className = "error";
        message.textContent = "Customer or product not found.";
        return;
    }

    const units = Number(quantityInput.value);
    const available = stockRemaining(item, salesData);

    if (units > available) {
        message.className = "error";
        message.textContent = "Only " + available + " units are available.";
        return;
    }

    let id = 7;

    for (let i = 0; i < salesData.length; i++) {
        if (Number(salesData[i].id) >= id) {
            id = Number(salesData[i].id) + 1;
        }
    }

    const saleTotal = Math.round(item.price * units * 100) / 100;

    const newSale = {
        id: id,
        date: today(),
        customerId: buyer.id,
        customer: buyer.name,
        productId: item.id,
        product: item.name,
        quantity: units,
        total: saleTotal,
        payment: paymentSelect.options[paymentSelect.selectedIndex].textContent
    };

    salesData.push(newSale);

    console.log("New sale:", newSale);
    console.log("All sales:", salesData);

    renderSalesHistory();
    renderRecentSales();
    renderCatalogTables();
    updateDashboard();

    saleForm.reset();
    document.getElementById("sale-total").textContent = "Total: 0 Tk";
    message.className = "message";
    message.textContent = "Sale has created successfully.";
}

function renderSalesHistory() {
    if (!historyTable) {
        return;
    }

    while (historyTable.rows.length > 1) {
        historyTable.deleteRow(1);
    }

    const salesData = readSales();

    for (let i = 0; i < salesData.length; i++) {
        const sale = salesData[i];

        addRow(historyTable, [
            sale.id,
            sale.date,
            sale.customer,
            sale.product,
            sale.quantity,
            formatPrice(sale.total),
            sale.payment
        ], -1);
    }
}

function renderRecentSales() {
    if (!recentTable) {
        return;
    }

    while (recentTable.rows.length > 1) {
        recentTable.deleteRow(1);
    }

    const salesData = readSales();

    for (let i = salesData.length - 1; i >= 0; i--) {
        const sale = salesData[i];

        addRow(recentTable, [
            sale.id,
            sale.customer,
            sale.product,
            formatPrice(sale.total)
        ], -1);
    }
}

function updateDashboard() {
    const todaySales = document.getElementById("today-sales");
    const orderCount = document.getElementById("order-count");
    const productCount = document.getElementById("product-count");
    const customerCount = document.getElementById("customer-count");

    const catalogData = readCatalog();
    const salesData = readSales();

    let totalToday = 0;
    let availableProducts = 0;

    for (let i = 0; i < salesData.length; i++) {
        if (salesData[i].date === today()) {
            totalToday += Number(salesData[i].total);
        }
    }

    for (let i = 0; i < catalogData.products.length; i++) {
        if (stockRemaining(catalogData.products[i], salesData) > 0) {
            availableProducts++;
        }
    }

    if (todaySales) {
        todaySales.textContent = formatPrice(totalToday);
    }

    if (orderCount) {
        orderCount.textContent = (6 + salesData.length) + " Orders";
    }

    if (productCount) {
        productCount.textContent = availableProducts + " Items";
    }

    if (customerCount) {
        customerCount.textContent = catalogData.customers.length + " Customers";
    }
}

function renderCatalogTables() {
    const catalogData = readCatalog();
    const salesData = readSales();

    if (productsTable) {
        while (productsTable.rows.length > 1) {
            productsTable.deleteRow(1);
        }

        for (let i = 0; i < catalogData.products.length; i++) {
            const product = catalogData.products[i];

            addRow(productsTable, [
                product.id,
                product.name,
                product.category,
                formatPrice(product.price),
                stockRemaining(product, salesData)
            ], -1);
        }
    }

    if (customersTable) {
        while (customersTable.rows.length > 1) {
            customersTable.deleteRow(1);
        }

        for (let i = 0; i < catalogData.customers.length; i++) {
            const customer = catalogData.customers[i];
            let purchaseTotal = Number(customer.purchases) || 0;

            for (let j = 0; j < salesData.length; j++) {
                if (salesData[j].customerId === customer.id) {
                    purchaseTotal += Number(salesData[j].total);
                }
            }

            addRow(customersTable, [
                customer.id,
                customer.name,
                customer.phone,
                customer.email,
                formatPrice(purchaseTotal)
            ], -1);
        }
    }
}

function searchTable(form) {
    const table = document.getElementById(form.dataset.table);
    const status = form.querySelector(".search-status");

    if (!table || !status) {
        return;
    }

    const query = form.elements.search.value.trim().toLowerCase();

    if (query === "") {
    status.className = "search-status error";
    status.textContent = "Enter something to search.";
    form.elements.search.focus();
    return;
}

    let count = 0;

    for (let i = 1; i < table.rows.length; i++) {
        const row = table.rows[i];
        let found = false;

        for (let j = 0; j < row.cells.length; j++) {
            const value = row.cells[j].textContent.toLowerCase();

            if (value.indexOf(query) !== -1) {
                found = true;
                break;
            }
        }

        if (found) {
            row.hidden = false;
            count++;
        } else {
            row.hidden = true;
        }
    }

    status.className = "search-status message";

    if (count > 0) {
        status.textContent = count + " matching results.";
    } else {
        status.textContent = "No matches found.";
    }
}

function clearSearch(form) {
    const table = document.getElementById(form.dataset.table);
    const status = form.querySelector(".search-status");

    if (!table) {
        return;
    }

    for (let i = 1; i < table.rows.length; i++) {
        table.rows[i].hidden = false;
    }

    if (status) {
        status.textContent = "";
    }
}

const sampleProducts = [
    {id: "101", name: "Wireless Mouse", category: "Accessories", price: 850, stock: 25},
    {id: "102", name: "Mechanical Keyboard", category: "Accessories", price: 2500, stock: 15},
    {id: "103", name: "USB Flash Drive 64GB", category: "Storage", price: 750, stock: 30},
    {id: "104", name: "Gaming Headphone", category: "Audio", price: 1800, stock: 12},
    {id: "105", name: "SSD 256GB", category: "Storage", price: 2800, stock: 20},
    {id: "106", name: "Webcam HD 1080p", category: "Accessories", price: 2200, stock: 8}
];

const sampleCustomers = [
    {id: "1", name: "Rahim Ahmed", phone: "019", email: "rahim.ahmed@gmail.com", purchases: 1700},
    {id: "2", name: "Karim Hasan", phone: "019", email: "karim.hasan@gmail.com", purchases: 2500},
    {id: "3", name: "Nusrat Jahan", phone: "019", email: "nusrat.jahan@gmail.com", purchases: 2250},
    {id: "4", name: "Tanvir Islam", phone: "019", email: "tanvir.islam@gmail.com", purchases: 1800},
    {id: "5", name: "Farhana Akter", phone: "019", email: "farhana.akter@gmail.com", purchases: 5600},
    {id: "6", name: "Sakib Hossain", phone: "019", email: "Sakib.Hossain@gmail.com", purchases: 2200}
];

const catalog = {
    products: sampleProducts,
    customers: sampleCustomers,
    categories: ["Accessories", "Storage", "Audio"]
};

const sales = [];

function readCatalog() {
    return catalog;
}

function readSales() {
    return sales;
}

function soldUnits(productId, salesList) {
    let total = 0;

    for (let i = 0; i < salesList.length; i++) {
        const sale = salesList[i];

        if (sale.items) {
            for (let j = 0; j < sale.items.length; j++) {
                if (sale.items[j].productId === productId) {
                    total += Number(sale.items[j].quantity);
                }
            }
        } else if (sale.productId === productId) {
            total += Number(sale.quantity);
        }
    }

    return total;
}
if (saleForm) {
    const customerSelect = document.getElementById("customer");
    const productSelect = document.getElementById("product");

    fillOptions(customerSelect, readCatalog().customers);
    fillOptions(productSelect, readCatalog().products);

    saleForm.addEventListener("input", function() {
        const message = document.getElementById("form-message");
        message.textContent = "";
        message.className = "message";
        updateTotal();
    });

    saleForm.addEventListener("change", function() {
        const message = document.getElementById("form-message");
        message.textContent = "";
        updateTotal();
    });

    saleForm.addEventListener("reset", function() {
        const total = document.getElementById("sale-total");
        const message = document.getElementById("form-message");

        if (total) {
            total.textContent = "Total: 0 Tk";
        }

        if (message) {
            message.textContent = "";
            message.className = "message";
        }
    });

    saleForm.addEventListener("submit", function(event) {
        event.preventDefault();

        if (saleForm.checkValidity() && validateSale()) {
    saveSale();
}
    });
}

const searchForms = document.querySelectorAll(".search-form");

for (let i = 0; i < searchForms.length; i++) {
    const form = searchForms[i];

    form.addEventListener("submit", function(event) {
        event.preventDefault();
        searchTable(form);
    });

    form.addEventListener("reset", function() {
        clearSearch(form);
    });
}



function stockRemaining(product, salesList) {
    return Number(product.stock) - soldUnits(product.id, salesList);
}

function fillOptions(select, records) {
    if (!select) {
        return;
    }

    const current = select.value;
    select.length = 1;

    for (let i = 0; i < records.length; i++) {
        const option = document.createElement("option");
        option.value = records[i].id;
        option.textContent = records[i].name + " (" + records[i].id + ")";
        select.appendChild(option);
    }

    select.value = current;
}

const managementForms = document.querySelectorAll(".management-form");

function normalized(value) {
    return value.trim().toLowerCase();
}

function phoneDigits(value) {
    return value.replace(/[\s()+-]/g, "").replace(/^880(?=1\d{9}$)/, "0");
}

function fail(field, message) {
    const feedback = field.form.querySelector(".feedback");

    if (feedback) {
        feedback.className = "feedback error";
        feedback.textContent = message;
    }

    return false;
}


function validateCustomer(form, customers, current) {
    const fields = form.elements;
    const email = normalized(fields.email.value);
    const phone = fields.phone.value.trim();

    if (!fields.name.value.trim()) {
        return fail(fields.name, "Enter a customer name.");
    }

    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
        return fail(fields.email, "Enter a valid email address.");
    }

    for (let i = 0; i < customers.length; i++) {
        if (current && customers[i].id === current.id) {
            continue;
        }

        if (normalized(customers[i].email) === email) {
            return fail(fields.email, "This email belongs to another customer.");
        }
    }

    if (phone !== (current ? current.phone : "")) {
        const digits = phoneDigits(phone);

        if (!/^\d{7,15}$/.test(digits)) {
            return fail(fields.phone, "Enter a phone number with 7 to 15 digits.");
        }

        for (let i = 0; i < customers.length; i++) {
            if (current && customers[i].id === current.id) {
                continue;
            }

            if (phoneDigits(customers[i].phone) === digits) {
                return fail(fields.phone, "This phone number belongs to another customer.");
            }
        }
    }

    return true;
}

function validateProduct(form, products, current) {
    const fields = form.elements;
    const name = normalized(fields.name.value);

    if (name === "") {
        return fail(fields.name, "Enter a product name.");
    }

    for (let i = 0; i < products.length; i++) {
        if (current && products[i].id === current.id) {
            continue;
        }

        if (normalized(products[i].name) === name) {
            return fail(fields.name, "A product with this name already exists.");
        }
    }

    if (!fields.category.value.trim()) {
        return fail(fields.category, "Select a category.");
    }

    if (fields.price && (fields.price.value === "" || Number(fields.price.value) <= 0)) {
        return fail(fields.price, "Enter a price greater than zero.");
    }

    return true;
}

function validateStock(field) {
    const units = Number(field.value);

    if (field.value === "" || units < 0 || units % 1 !== 0) {
        return fail(field, "Enter zero or a positive whole number.");
    }

    return true;
}

function updateRecordChoices(catalogData) {
    const categorySelects = document.querySelectorAll('select[name="category"]');

    for (let i = 0; i < categorySelects.length; i++) {
        const select = categorySelects[i];
        const current = select.value;

        select.length = 1;

        for (let j = 0; j < catalogData.categories.length; j++) {
            const option = document.createElement("option");
            option.value = catalogData.categories[j];
            option.textContent = catalogData.categories[j];
            select.appendChild(option);
        }

        select.value = current;
    }

    for (let i = 0; i < managementForms.length; i++) {
        const form = managementForms[i];
        const select = form.elements.record;

        if (!select) {
            continue;
        }

        if (form.id === "update-customer") {
            fillOptions(select, catalogData.customers);
        } else {
            fillOptions(select, catalogData.products);
        }
    }
}

function loadSelectedRecord(form) {
    const fields = form.elements;
    const catalogData = readCatalog();
    let records;

    if (form.id === "update-customer") {
        records = catalogData.customers;
    } else {
        records = catalogData.products;
    }

    let current = null;

    for (let i = 0; i < records.length; i++) {
        if (records[i].id === fields.record.value) {
            current = records[i];
            break;
        }
    }

    const inputs = form.querySelectorAll("input, select[name='category']");

    for (let i = 0; i < inputs.length; i++) {
        const input = inputs[i];
        input.setCustomValidity("");

        if (current && current[input.name] !== undefined) {
            input.value = current[input.name];
        } else {
            input.value = "";
        }
    }

    if (current && form.id === "update-stock") {
        fields.stock.value = stockRemaining(current, readSales());
    }
}

function saveCategory(form, catalogData) {
    const input = form.elements.name;
    const name = input.value.trim().replace(/\s+/g, " ");

    if (name === "") {
        return fail(input, "Enter a category name.");
    }

    for (let i = 0; i < catalogData.categories.length; i++) {
        if (normalized(catalogData.categories[i]) === normalized(name)) {
            return fail(input, "This category already exists.");
        }
    }

    catalogData.categories.push(name);
    updateRecordChoices(catalogData);
    form.reset();

    const feedback = form.querySelector(".feedback");
    feedback.className = "feedback message";
    feedback.textContent = name + " added to both product category lists.";
}

function nextRecordId(records) {
    let largestId = 0;

    for (let i = 0; i < records.length; i++) {
        const currentId = Number(records[i].id);

        if (currentId > largestId) {
            largestId = currentId;
        }
    }

    return String(largestId + 1);
}

function saveRecord(form) {
    const catalogData = readCatalog();
    const fields = form.elements;

    if (form.id === "add-category") {
        saveCategory(form, catalogData);
        return;
    }

    const isCustomer = form.id === "add-customer" || form.id === "update-customer";
    const records = isCustomer ? catalogData.customers : catalogData.products;
    let current = null;

    if (fields.record) {
        for (let i = 0; i < records.length; i++) {
            if (records[i].id === fields.record.value) {
                current = records[i];
                break;
            }
        }

        if (current === null) {
            fail(fields.record, "Select an existing record.");
            return;
        }
    }

    const record = current || {id: nextRecordId(records)};
    let result = "";

    if (isCustomer) {
        if (!validateCustomer(form, records, current)) {
            return;
        }

        record.name = fields.name.value.trim();
        record.email = fields.email.value.trim();
        record.phone = fields.phone.value.trim();

        if (!current) {
            record.purchases = 0;
            result = "Customer added.";
        } else {
            result = "Customer information updated.";
        }
    } else {
        if (fields.name) {
            if (!validateProduct(form, records, current)) {
                return;
            }

            record.name = fields.name.value.trim();
            record.category = fields.category.value.trim();
            record.price = Number(fields.price.value);
        }

        if (fields.stock) {
            if (!validateStock(fields.stock)) {
                return;
            }

            if (form.id === "update-stock") {
                record.stock = Number(fields.stock.value) + soldUnits(record.id, readSales());
            } else {
                record.stock = Number(fields.stock.value);
            }
        }

        if (!current) {
            result = "Product added.";
        } else if (form.id === "update-stock") {
            result = "Stock updated.";
        } else {
            result = "Product information updated.";
        }
    }

    if (!current) {
        records.push(record);
    }

    form.reset();
    updateRecordChoices(catalogData);

    const saleFormElement = document.getElementById("sale-form");

    if (saleFormElement && isCustomer && !current) {
        const customerSelect = saleFormElement.elements.customer;
        fillOptions(customerSelect, catalogData.customers);
        customerSelect.value = record.id;
        result = record.name + " added and selected for this sale.";
    }

    if (typeof renderCatalogTables === "function") {
        renderCatalogTables();
    }

    if (typeof updateDashboard === "function") {
        updateDashboard();
    }

    const feedback = form.querySelector(".feedback");

    if (feedback) {
        feedback.className = "feedback message";
        feedback.textContent = result;
    }
}

function clearManagementMessage(form) {
    const feedback = form.querySelector(".feedback");

    if (feedback) {
        feedback.textContent = "";
        feedback.className = "feedback message";
    }
}

updateRecordChoices(readCatalog());

for (let i = 0; i < managementForms.length; i++) {
    const form = managementForms[i];
    const feedback = form.querySelector(".feedback");

    form.addEventListener("input", function(event) {
        event.target.setCustomValidity("");
        clearManagementMessage(form);
    });

    form.addEventListener("change", function() {
        clearManagementMessage(form);
    });

    form.addEventListener("invalid", function(event) {
        if (feedback) {
            feedback.className = "feedback error";
            feedback.textContent = event.target.validationMessage;
        }
    }, true);

    if (form.elements.record) {
        form.elements.record.addEventListener("change", function() {
            loadSelectedRecord(form);
            clearManagementMessage(form);
        });
    }

    form.addEventListener("submit", function(event) {
        event.preventDefault();

      if (!form.checkValidity()) {
    return;
}
        saveRecord(form);
    });
}
