import createRow from './createRow.js';
import clickedBtn from './clickedBtn.js';

const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

let orders = [];

const tableBody = document.getElementById("ordersTable");


// Load orders from database
async function loadOrders() {

    tableBody.innerHTML = `
        <tr>
            <td colspan="5">Loading your orders...</td>
        </tr>
    `;

    try {

        const response = await fetch(`${API_URL}?action=myOrders`, {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            }
        });

        const result = await response.json();

        // Check login
        if (response.status === 401) {
            window.location.href = "auth.html";
            return;
        }

        if (!response.ok) {
            throw new Error(result.error || "Failed to load orders.");
        }

        // Backend returns an array directly
        if (!Array.isArray(result)) {
            throw new Error("Invalid orders response.");
        }

        orders = result;

        Filter("all");

    } catch (error) {

        console.error("Error loading orders:", error);

        tableBody.innerHTML = `
            <tr>
                <td colspan="5">
                    Failed to load orders. Please try again later.
                </td>
            </tr>
        `;
    }
}


// Filter orders by status
function Filter(status) {

    clickedBtn(status);

    const filteredOrders = status.toLowerCase() === "all"
        ? orders
        : orders.filter(order =>
            String(order.order_status).toLowerCase() === status.toLowerCase()
        );

    if (filteredOrders.length === 0) {

        tableBody.innerHTML = `
            <tr>
                <td colspan="5">
                    There are no ${status === "all" ? "" : status + " "}orders yet!
                </td>
            </tr>
        `;

        return;
    }

    tableBody.innerHTML = filteredOrders
        .map(order => createRow(order))
        .join("");
}


// Make Filter available for HTML onclick
window.Filter = Filter;


// Initial loading
loadOrders();

export default Filter;