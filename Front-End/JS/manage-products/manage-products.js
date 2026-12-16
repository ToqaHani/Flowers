const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

let products = [];
let categories = [];
let lowStockProducts = [];
let searchTimer = null;


// ==========================================
// Notification Pop-up
// ==========================================

function showNotification(type, message, title = null) {

    const modal = document.getElementById("notificationModal");
    const box = modal.querySelector(".notification-box");

    const icon = document.getElementById("notificationIcon");
    const titleElement = document.getElementById("notificationTitle");
    const messageElement = document.getElementById("notificationMessage");
    const actions = document.getElementById("notificationActions");

    box.className = `notification-box ${type}`;

    const settings = {

        success: {
            title: "Success!",
            icon: "fa-solid fa-check"
        },

        error: {
            title: "Something Went Wrong!",
            icon: "fa-solid fa-xmark"
        },

        confirm: {
            title: "Are You Sure?",
            icon: "fa-solid fa-triangle-exclamation"
        }

    };

    const current = settings[type] || settings.error;

    icon.innerHTML = `<i class="${current.icon}"></i>`;

    titleElement.textContent = title || current.title;

    messageElement.textContent = message;

    actions.innerHTML = "";

    modal.style.display = "flex";

    return new Promise(resolve => {

        if (type === "confirm") {

            const cancelButton = document.createElement("button");

            cancelButton.type = "button";
            cancelButton.className = "notification-btn secondary";
            cancelButton.textContent = "Cancel";

            const confirmButton = document.createElement("button");

            confirmButton.type = "button";
            confirmButton.className = "notification-btn danger";
            confirmButton.textContent = "Delete";

            cancelButton.onclick = () => {

                modal.style.display = "none";

                resolve(false);

            };

            confirmButton.onclick = () => {

                modal.style.display = "none";

                resolve(true);

            };

            actions.append(cancelButton, confirmButton);

        } else {

            const okButton = document.createElement("button");

            okButton.type = "button";
            okButton.className = "notification-btn primary";
            okButton.textContent = "OK";

            okButton.onclick = () => {

                modal.style.display = "none";

                resolve(true);

            };

            actions.appendChild(okButton);

        }

    });

}


// Close notification when clicking outside

document.getElementById("notificationModal").addEventListener(
    "click",
    function (event) {

        if (event.target === this) {

            this.style.display = "none";

        }

    }
);


// ==========================================
// API Request
// ==========================================

async function apiRequest(action, options = {}, id = null) {

    let url = `${API_URL}?action=${action}`;

    if (id !== null) {
        url += `&id=${encodeURIComponent(id)}`;
    }

    const response = await fetch(url, {

        ...options,

        credentials: "include",

        headers: {
            Accept: "application/json",
            ...(options.headers || {})
        }

    });

    let result;

    try {

        result = await response.json();

    } catch {

        throw new Error("Invalid response from server.");

    }

    if (!response.ok || result.success === false) {

        const errors = result.errors
            ? Object.values(result.errors).join("\n")
            : "";

        throw new Error(
            errors || result.message || "Something went wrong."
        );

    }

    return result;

}


// ==========================================
// Escape HTML
// ==========================================

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({

        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"

    })[character]);

}


// ==========================================
// Get Image URL
// ==========================================

function resolveImageUrl(imagePath) {

    if (!imagePath) return "";

    const value = String(imagePath).trim();

    if (/^https?:\/\//i.test(value)) {
        return value;
    }

    if (value.startsWith("/uploads/flowers/")) {

        return `http://127.0.0.1:8000/Back-End/public${value}`;

    }

    return new URL(value, window.location.href).toString();

}


// ==========================================
// Show Message Inside Table
// ==========================================

function showTableMessage(message) {

    const list = document.getElementById("productList");

    list.innerHTML = `

        <tr>

            <td colspan="6" style="text-align:center; padding:25px;">

                ${escapeHTML(message)}

            </td>

        </tr>

    `;

}


// ==========================================
// Load All Products
// ==========================================

async function loadProducts() {

    const search = document.getElementById("search").value.trim();

    let action = "allFlowers";

    if (search) {

        action += `&search=${encodeURIComponent(search)}`;

    }

    try {

        const result = await apiRequest(action);

        products = result.data.flowers || [];

        renderProducts();

        await loadStats();

    } catch (error) {

        console.error(error);

        showTableMessage(`Could not load products: ${error.message}`);

    }

}


// ==========================================
// Display Products
// ==========================================

function renderProducts() {

    const list = document.getElementById("productList");

    list.innerHTML = "";

    if (products.length === 0) {

        showTableMessage("No products found.");

        return;

    }

    products.forEach(product => {

        const id = Number(product.flower_id);

        const row = document.createElement("tr");


        // Image

        const imageCell = document.createElement("td");

        if (product.image) {

            const image = document.createElement("img");

            image.src = resolveImageUrl(product.image);

            image.alt = product.name;

            image.loading = "lazy";

            image.onerror = () => {

                image.style.visibility = "hidden";

            };

            imageCell.appendChild(image);

        } else {

            imageCell.textContent = "No image";

        }


        // Name

        const nameCell = document.createElement("td");

        nameCell.textContent = product.name;


        // Category

        const categoryCell = document.createElement("td");

        categoryCell.textContent = product.category;


        // Price

        const priceCell = document.createElement("td");

        priceCell.textContent =
            `${Number(product.price).toLocaleString("en-US")} EGP`;


        // Stock

        const stockCell = document.createElement("td");

        stockCell.textContent = product.stock;


        // Actions

        const actionsCell = document.createElement("td");


        // Edit Button

        const editButton = document.createElement("button");

        editButton.type = "button";

        editButton.className = "edit-btn";

        editButton.textContent = "Edit";

        editButton.addEventListener("click", () => {

            editProduct(id);

        });


        // Delete Button

        const deleteButton = document.createElement("button");

        deleteButton.type = "button";

        deleteButton.className = "delete-btn";

        deleteButton.textContent = "Delete";

        deleteButton.addEventListener("click", () => {

            deleteProduct(id);

        });


        actionsCell.append(editButton, deleteButton);

        row.append(

            imageCell,
            nameCell,
            categoryCell,
            priceCell,
            stockCell,
            actionsCell

        );

        list.appendChild(row);

    });

}


// ==========================================
// Load Fixed Categories
// ==========================================

async function loadCategories() {

    const originalCategories = [

        "Flowers",
        "Bouquets",
        "Birthday",
        "Love",
        "Graduation",
        "Just Because",
        "Cards"

    ];

    const select = document.getElementById("category");

    const selectedValue = select.value;

    select.innerHTML = '<option value="">Select Category</option>';

    originalCategories.forEach(name => {

        const option = document.createElement("option");

        option.value = name;

        option.textContent = name;

        select.appendChild(option);

    });

    if (selectedValue) {

        select.value = selectedValue;

    }

}


// ==========================================
// Load Statistics
// ==========================================

async function loadStats() {

    const result = await apiRequest("flowerStats");

    const stats = result.data;

    document.getElementById("totalProducts").textContent =
        stats.total_flowers ?? 0;

    document.getElementById("totalCategories").textContent =
        stats.total_categories ?? 0;

    document.getElementById("lowStock").textContent =
        stats.low_stock ?? 0;

}


// ==========================================
// Open Low Stock Modal
// ==========================================

async function openLowStockModal() {

    const modal = document.getElementById("lowStockModal");

    modal.style.display = "flex";

    const list = document.getElementById("lowStockList");

    list.innerHTML = `

        <tr>
            <td colspan="4" class="no-low-stock">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Loading low stock products...
            </td>
        </tr>

    `;

    await loadLowStockProducts();

}


// ==========================================
// Close Low Stock Modal
// ==========================================

function closeLowStockModal() {

    document.getElementById("lowStockModal").style.display = "none";

}


// ==========================================
// Load Low Stock Products From Backend
// ==========================================

async function loadLowStockProducts() {

    const list = document.getElementById("lowStockList");

    try {

        // Backend returns products where stock <= 4

        const result = await apiRequest("allFlowers&low_stock=true");

        lowStockProducts = result.data.flowers || [];

        renderLowStockProducts();

    } catch (error) {

        console.error(error);

        list.innerHTML = `

            <tr>
                <td colspan="4" class="no-low-stock">
                    Could not load low stock products.
                    <br>
                    ${escapeHTML(error.message)}
                </td>
            </tr>

        `;

    }

}


// ==========================================
// Display Low Stock Products
// ==========================================

function renderLowStockProducts() {

    const list = document.getElementById("lowStockList");

    list.innerHTML = "";

    if (lowStockProducts.length === 0) {

        list.innerHTML = `

            <tr>

                <td colspan="4" class="no-low-stock">

                    <i class="fa-solid fa-circle-check"></i>

                    Great! There are no low stock products.

                </td>

            </tr>

        `;

        return;

    }

    lowStockProducts.forEach(product => {

        const id = Number(product.flower_id);

        const row = document.createElement("tr");

        // Product Name

        const nameCell = document.createElement("td");

        nameCell.textContent = product.name;


        // Current Stock

        const currentStockCell = document.createElement("td");

        const stockBadge = document.createElement("span");

        stockBadge.className = "stock-warning";

        stockBadge.textContent = `${product.stock} left`;

        currentStockCell.appendChild(stockBadge);


        // New Stock Input

        const newStockCell = document.createElement("td");

        const stockInput = document.createElement("input");

        stockInput.type = "number";

        stockInput.min = "0";

        stockInput.step = "1";

        stockInput.value = product.stock;

        stockInput.className = "stock-input";

        stockInput.id = `newStock-${id}`;

        stockInput.setAttribute(
            "aria-label",
            `New stock for ${product.name}`
        );

        newStockCell.appendChild(stockInput);


        // Update Button

        const actionCell = document.createElement("td");

        const updateButton = document.createElement("button");

        updateButton.type = "button";

        updateButton.className = "update-stock-btn";

        updateButton.innerHTML = `
            <i class="fa-solid fa-floppy-disk"></i>
            Update
        `;

        updateButton.addEventListener("click", () => {

            updateLowStock(id, updateButton);

        });

        actionCell.appendChild(updateButton);


        row.append(

            nameCell,
            currentStockCell,
            newStockCell,
            actionCell

        );

        list.appendChild(row);

    });

}


// ==========================================
// Update Low Stock Product
// ==========================================

async function updateLowStock(id, button) {

    const input = document.getElementById(`newStock-${id}`);

    if (!input) return;

    const newStock = input.value.trim();

    // Validate stock

    if (newStock === "" || !Number.isInteger(Number(newStock)) || Number(newStock) < 0) {

        showNotification(
            "error",
            "Please enter a valid non-negative whole number for stock."
        );

        return;

    }

    const product = lowStockProducts.find(
        item => Number(item.flower_id) === Number(id)
    );

    if (!product) {

        showNotification(
            "error",
            "Product not found. Please refresh the list."
        );

        return;

    }

    // Prevent unnecessary updates

    if (Number(newStock) === Number(product.stock)) {

        showNotification(
            "error",
            "The new stock is the same as the current stock."
        );

        return;

    }

    const formData = new FormData();

    // Send only the stock field to the Backend

    formData.append("stock", newStock);

    button.disabled = true;

    button.innerHTML = `
        <i class="fa-solid fa-spinner fa-spin"></i>
        Saving...
    `;

    try {

        // Update stock in database

        await apiRequest(

            "updateFlower",

            {
                method: "POST",
                body: formData
            },

            id

        );

        // Reload products and statistics

        await loadProducts();

        // Reload low stock list

        await loadLowStockProducts();

        // Show success popup

        showNotification(
            "success",
            `The stock of "${product.name}" has been updated successfully.`
        );

    } catch (error) {

        showNotification("error", error.message);

    } finally {

        button.disabled = false;

        button.innerHTML = `
            <i class="fa-solid fa-floppy-disk"></i>
            Update
        `;

    }

}


// ==========================================
// Search Products
// ==========================================

function displayProducts() {

    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {

        loadProducts();

    }, 250);

}


// ==========================================
// Open Add Product Form
// ==========================================

function openForm() {

    document.getElementById("productForm").reset();

    document.getElementById("editId").value = "";

    document.getElementById("formTitle").textContent =
        "Add New Product";

    document.getElementById("productModal").style.display = "flex";

}


// ==========================================
// Close Form
// ==========================================

function closeForm() {

    document.getElementById("productModal").style.display = "none";

}


// ==========================================
// Edit Product
// ==========================================

function editProduct(id) {

    const product = products.find(

        item => Number(item.flower_id) === Number(id)

    );

    if (!product) {

        showNotification(

            "error",

            "Product not found. Refresh the page and try again."

        );

        return;

    }

    document.getElementById("productForm").reset();

    document.getElementById("editId").value = product.flower_id;

    document.getElementById("name").value = product.name || "";

    document.getElementById("category").value =
        product.category || "";

    document.getElementById("price").value = product.price;

    document.getElementById("stock").value = product.stock;

    document.getElementById("image").value =
        product.image || "";

    document.getElementById("description").value =
        product.description || "";

    document.getElementById("formTitle").textContent =
        "Edit Product";

    document.getElementById("productModal").style.display = "flex";

}


// ==========================================
// Delete Product
// ==========================================

async function deleteProduct(id) {

    const product = products.find(

        item => Number(item.flower_id) === Number(id)

    );

    if (!product) return;

    const confirmed = await showNotification(

        "confirm",

        `Are you sure you want to delete "${product.name}"?`

    );

    if (!confirmed) return;

    try {

        await apiRequest(

            "deleteFlower",

            {
                method: "DELETE"
            },

            id

        );

        await loadProducts();

        showNotification(

            "success",

            "The product has been deleted successfully."

        );

    } catch (error) {

        showNotification("error", error.message);

    }

}


// ==========================================
// Add / Update Product
// ==========================================

document.getElementById("productForm").addEventListener(

    "submit",

    async function (event) {

        event.preventDefault();

        const editId = document.getElementById("editId").value;

        const formData = new FormData();

        formData.append(
            "name",
            document.getElementById("name").value.trim()
        );

        formData.append(
            "category",
            document.getElementById("category").value
        );

        formData.append(
            "price",
            document.getElementById("price").value
        );

        formData.append(
            "stock",
            document.getElementById("stock").value
        );

        formData.append(
            "description",
            document.getElementById("description").value.trim()
        );


        const imageUrl = document.getElementById("image").value.trim();

        if (imageUrl) {

            formData.append("image", imageUrl);

        }


        const imageFile = document.getElementById("imageFile").files[0];

        if (imageFile) {

            formData.append("image", imageFile);

        }


        const saveButton = document.querySelector(".save-btn");

        saveButton.disabled = true;

        saveButton.textContent = "Saving...";


        try {

            if (editId) {

                await apiRequest(

                    "updateFlower",

                    {
                        method: "POST",
                        body: formData
                    },

                    editId

                );

                closeForm();

                await loadCategories();

                await loadProducts();

                showNotification(

                    "success",

                    "The product has been updated successfully."

                );

            } else {

                await apiRequest(

                    "createFlower",

                    {
                        method: "POST",
                        body: formData
                    }

                );

                closeForm();

                await loadCategories();

                await loadProducts();

                showNotification(

                    "success",

                    "The new product has been added successfully."

                );

            }

        } catch (error) {

            showNotification("error", error.message);

        } finally {

            saveButton.disabled = false;

            saveButton.textContent = "Save Product";

        }

    }

);


// ==========================================
// Close Add / Edit Modal When Clicking Outside
// ==========================================

document.getElementById("productModal").addEventListener(

    "click",

    function (event) {

        if (event.target === this) {

            closeForm();

        }

    }

);


// ==========================================
// Close Low Stock Modal When Clicking Outside
// ==========================================

document.getElementById("lowStockModal").addEventListener(

    "click",

    function (event) {

        if (event.target === this) {

            closeLowStockModal();

        }

    }

);


// ==========================================
// Initialize Page
// ==========================================

async function initializeManageProducts() {

    await loadCategories();

    await loadProducts();

}

initializeManageProducts();