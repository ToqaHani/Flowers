const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector(".top-bar input");
const ordersTable = document.querySelector("tbody");

let orders = [];
let selectedStatus = "All";


// ==========================================
// Helper: Escape HTML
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
// Notification Pop-up
// ==========================================

function showNotification(type, message, title = null) {

    const modal = document.getElementById("notificationModal");

    const box = modal.querySelector(".notification-box");

    const icon = document.getElementById("notificationIcon");

    const titleElement = document.getElementById("notificationTitle");

    const messageElement = document.getElementById("notificationMessage");

    const actions = document.getElementById("notificationActions");


    const settings = {

        success: {
            title: "Success!",
            icon: "fa-solid fa-check"
        },

        error: {
            title: "Something Went Wrong!",
            icon: "fa-solid fa-xmark"
        }

    };

    const current = settings[type] || settings.error;

    box.className = `notification-box ${type}`;

    icon.innerHTML = `<i class="${current.icon}"></i>`;

    titleElement.textContent = title || current.title;

    messageElement.textContent = message;

    actions.innerHTML = `

        <button
            type="button"
            class="notification-btn primary"
            onclick="closeNotification()"
        >
            OK
        </button>

    `;

    modal.style.display = "flex";

}


// Close Notification

function closeNotification() {

    document.getElementById("notificationModal").style.display = "none";

}


// Close notification when clicking outside

document.getElementById("notificationModal").addEventListener(

    "click",

    function (event) {

        if (event.target === this) {

            closeNotification();

        }

    }

);


// ==========================================
// Load All Orders
// ==========================================

async function loadOrders() {

    try {

        const response = await fetch(

            `${API_URL}?action=adminOrders`,

            {
                method: "GET",
                credentials: "include"
            }

        );

        if (!response.ok) {

            throw new Error("Failed to load orders.");

        }

        orders = await response.json();

        if (!Array.isArray(orders)) {

            throw new Error("Invalid orders response.");

        }

        displayOrders();

    } catch (error) {

        console.error(error);

        ordersTable.innerHTML = `

            <tr>

                <td colspan="7">
                    Failed to load orders.
                </td>

            </tr>

        `;

        showNotification("error", error.message);

    }

}


// ==========================================
// Display Orders
// ==========================================

function displayOrders() {

    const searchText = searchInput.value.toLowerCase().trim();

    const filteredOrders = orders.filter(order => {

        const matchesStatus =

            selectedStatus === "All" ||

            order.order_status === selectedStatus;


        const matchesSearch =

            String(order.order_id).includes(searchText) ||

            String(order.full_name ?? "").toLowerCase().includes(searchText) ||

            String(order.products ?? "").toLowerCase().includes(searchText);


        return matchesStatus && matchesSearch;

    });


    ordersTable.innerHTML = "";


    if (filteredOrders.length === 0) {

        ordersTable.innerHTML = `

            <tr>

                <td colspan="7">
                    No orders found.
                </td>

            </tr>

        `;

        return;

    }


    filteredOrders.forEach(order => {

        const row = document.createElement("tr");

        const statusClass = String(order.order_status ?? "")
            .toLowerCase()
            .trim()
            .replace(/\s+/g, "-");

        const orderDate = new Date(order.order_date).toLocaleDateString();


        row.innerHTML = `

            <td>#${escapeHTML(order.order_id)}</td>

            <td>${escapeHTML(order.full_name)}</td>

            <td>${escapeHTML(order.products || "No products")}</td>

            <td>${escapeHTML(orderDate)}</td>

            <td>${escapeHTML(order.total)}</td>

            <td>

                <span class="status ${escapeHTML(statusClass)}">

                    ${escapeHTML(order.order_status)}

                </span>

            </td>

            <td>

                <button
                    class="btn-view"
                    onclick="viewOrder(${Number(order.order_id)})"
                >
                    View
                </button>

                <select
                    class="status-select"
                    id="status-${Number(order.order_id)}"
                >

                    <option value="Pending">Pending</option>

                    <option value="Processing">Processing</option>

                    <option value="Shipped">Shipped</option>

                    <option value="Delivered">Delivered</option>

                    <option value="Cancelled">Cancelled</option>

                </select>

                <button
                    class="btn-update"
                    onclick="updateStatus(${Number(order.order_id)})"
                >
                    Update
                </button>

            </td>

        `;


        ordersTable.appendChild(row);


        document.getElementById(`status-${order.order_id}`).value =

            order.order_status;

    });

}


// ==========================================
// Filter Orders
// ==========================================

tabs.forEach(tab => {

    tab.addEventListener("click", () => {

        tabs.forEach(button => {

            button.classList.remove("active");

        });

        tab.classList.add("active");

        selectedStatus = tab.textContent.trim();

        displayOrders();

    });

});


// ==========================================
// Search Orders
// ==========================================

searchInput.addEventListener("input", displayOrders);


// ==========================================
// Close Order Details Pop-up
// ==========================================

function closeOrderDetails() {

    document.getElementById("orderDetailsModal").style.display = "none";

}


// Close details when clicking outside

document.getElementById("orderDetailsModal").addEventListener(

    "click",

    function (event) {

        if (event.target === this) {

            closeOrderDetails();

        }

    }

);


// ==========================================
// Display Order Details
// ==========================================

function displayOrderDetails(details) {

    const modal = document.getElementById("orderDetailsModal");

    const content = document.getElementById("orderDetailsContent");

    const orderNumber = document.getElementById("detailsOrderNumber");


    const order = details[0];


    orderNumber.textContent = `Order #${order.order_id}`;


    let productsHTML = "";


    details.forEach(item => {

        productsHTML += `

            <div class="detail-product">

                <span>

                    ${escapeHTML(item.product_name || "Product")}

                    x ${escapeHTML(item.quantity)}

                </span>

                <span>

                    ${escapeHTML(item.unit_price ?? "")}

                </span>

            </div>

        `;

    });


    const statusClass = String(order.order_status ?? "")
        .toLowerCase()
        .trim()
        .replace(/\s+/g, "-");


    content.innerHTML = `

        <div class="details-section">

            <h3>Customer Information</h3>

            <div class="detail-row">

                <span>Customer Name</span>

                <span>${escapeHTML(order.full_name)}</span>

            </div>

            <div class="detail-row">

                <span>Email</span>

                <span>${escapeHTML(order.email)}</span>

            </div>

            <div class="detail-row">

                <span>Order Date</span>

                <span>${escapeHTML(new Date(order.order_date).toLocaleDateString())}</span>

            </div>

        </div>


        <div class="details-section">

            <h3>Order Information</h3>

            <div class="detail-row">

                <span>Total</span>

                <span>${escapeHTML(order.total)} EGP</span>

            </div>

            <div class="detail-row">

                <span>Payment Method</span>

                <span>${escapeHTML(order.payment_method)}</span>

            </div>

            <div class="detail-row">

                <span>Payment Status</span>

                <span>${escapeHTML(order.payment_status)}</span>

            </div>

            <div class="detail-row">

                <span>Order Status</span>

                <span class="status ${escapeHTML(statusClass)}">

                    ${escapeHTML(order.order_status)}

                </span>

            </div>

        </div>


        <div class="details-section">

            <h3>Products</h3>

            <div class="details-products">

                ${productsHTML}

            </div>

        </div>

    `;


    modal.style.display = "flex";

}


// ==========================================
// View Order Details
// ==========================================

async function viewOrder(orderId) {

    try {

        const response = await fetch(

            `${API_URL}?action=adminOrderDetails&order_id=${encodeURIComponent(orderId)}`,

            {
                method: "GET",
                credentials: "include"
            }

        );


        if (!response.ok) {

            throw new Error("Failed to load order details.");

        }


        const details = await response.json();


        if (!Array.isArray(details) || details.length === 0) {

            showNotification(

                "error",

                "No order details found."

            );

            return;

        }


        displayOrderDetails(details);


    } catch (error) {

        console.error(error);

        showNotification(

            "error",

            "Failed to load order details."

        );

    }

}


// ==========================================
// Update Order Status
// ==========================================

async function updateStatus(orderId) {

    const statusSelect = document.getElementById(`status-${orderId}`);

    const updateButton = statusSelect.nextElementSibling;

    const newStatus = statusSelect.value;


    const currentOrder = orders.find(

        order => Number(order.order_id) === Number(orderId)

    );


    if (!currentOrder) return;


    if (currentOrder.order_status === newStatus) {

        showNotification(

            "error",

            "Please select a different status before updating."

        );

        return;

    }


    updateButton.disabled = true;

    updateButton.textContent = "Updating...";


    try {

        const response = await fetch(

            `${API_URL}?action=updateOrderStatus`,

            {

                method: "POST",

                credentials: "include",

                headers: {

                    "Content-Type": "application/json"

                },

                body: JSON.stringify({

                    order_id: orderId,

                    order_status: newStatus

                })

            }

        );


        const result = await response.json();


        if (!response.ok) {

            throw new Error(

                result.error || "Failed to update status."

            );

        }


        await loadOrders();


        showNotification(

            "success",

            `Order #${orderId} status has been updated to ${newStatus}.`

        );


    } catch (error) {

        console.error(error);

        showNotification(

            "error",

            error.message

        );

    } finally {

        updateButton.disabled = false;

        updateButton.textContent = "Update";

    }

}


// ==========================================
// Start
// ==========================================

loadOrders();