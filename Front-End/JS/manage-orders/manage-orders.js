const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector(".top-bar input");
const ordersTable = document.querySelector("tbody");

let orders = [];
let selectedStatus = "All";


// Load all orders
async function loadOrders() {
    try {
        const response = await fetch(`${API_URL}?action=adminOrders`, {
            method: "GET",
            credentials: "include"
        });

        if (!response.ok) {
            throw new Error("Failed to load orders");
        }

        orders = await response.json();

        displayOrders();

    } catch (error) {
        console.error(error);

        ordersTable.innerHTML = `
            <tr>
                <td colspan="7">Failed to load orders.</td>
            </tr>
        `;
    }
}


// Display orders
function displayOrders() {
    const searchText = searchInput.value.toLowerCase().trim();

    const filteredOrders = orders.filter(order => {
        const matchesStatus =
            selectedStatus === "All" ||
            order.order_status === selectedStatus;

        const matchesSearch =
            String(order.order_id).includes(searchText) ||
            order.full_name.toLowerCase().includes(searchText) ||
            (order.products || "").toLowerCase().includes(searchText);

        return matchesStatus && matchesSearch;
    });

    ordersTable.innerHTML = "";

    if (filteredOrders.length === 0) {
        ordersTable.innerHTML = `
            <tr>
                <td colspan="7">No orders found.</td>
            </tr>
        `;
        return;
    }

    filteredOrders.forEach(order => {
        const row = document.createElement("tr");

        const statusClass = order.order_status.toLowerCase();
        const orderDate = new Date(order.order_date).toLocaleDateString();

        row.innerHTML = `
            <td>#${order.order_id}</td>
            <td>${order.full_name}</td>
            <td>${order.products || "No products"}</td>
            <td>${orderDate}</td>
            <td>${order.total}</td>
            <td>
                <span class="status ${statusClass}">
                    ${order.order_status}
                </span>
            </td>
            <td>
                <button class="btn-view" onclick="viewOrder(${order.order_id})">
                    View
                </button>

                <select id="status-${order.order_id}">
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>

                <button onclick="updateStatus(${order.order_id})">
                    Update
                </button>
            </td>
        `;

        ordersTable.appendChild(row);

        document.getElementById(`status-${order.order_id}`).value =
            order.order_status;
    });
}


// Filter orders
tabs.forEach(tab => {
    tab.addEventListener("click", () => {
        tabs.forEach(button => button.classList.remove("active"));

        tab.classList.add("active");

        selectedStatus = tab.textContent.trim();

        displayOrders();
    });
});


// Search orders
searchInput.addEventListener("input", displayOrders);


// View order details
async function viewOrder(orderId) {
    try {
        const response = await fetch(
            `${API_URL}?action=adminOrderDetails&order_id=${orderId}`,
            {
                method: "GET",
                credentials: "include"
            }
        );

        if (!response.ok) {
            throw new Error("Failed to load order details");
        }

        const details = await response.json();

        if (details.length === 0) {
            alert("No order details found.");
            return;
        }

        const order = details[0];

        let message = `
Order ID: ${order.order_id}
Customer: ${order.full_name}
Email: ${order.email}
Date: ${order.order_date}
Total: ${order.total}
Payment Method: ${order.payment_method}
Payment Status: ${order.payment_status}
Order Status: ${order.order_status}

Products:
`;

        details.forEach(item => {
            message += `
${item.product_name || "Product"} - Quantity: ${item.quantity}
`;
        });

        alert(message);

    } catch (error) {
        console.error(error);
        alert("Failed to load order details.");
    }
}


// Update order status
async function updateStatus(orderId) {
    const statusSelect = document.getElementById(`status-${orderId}`);
    const newStatus = statusSelect.value;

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
            throw new Error(result.error || "Failed to update status");
        }

        alert("Order status updated successfully!");

        await loadOrders();

    } catch (error) {
        console.error(error);
        alert(error.message);
    }
}


// Start
loadOrders();