import handleDetails from "./handleDetails.js";

function createRow(order) {

    const orderId = Number(order.order_id);

    const orderDate = order.order_date
        ? new Date(order.order_date).toLocaleDateString("en-GB")
        : "N/A";

    const total = Number(order.total);

    const formattedTotal = new Intl.NumberFormat("en-EG", {
        style: "currency",
        currency: "EGP"
    }).format(Number.isFinite(total) ? total : 0);

    const status = String(order.order_status || "Unknown").toLowerCase();

    // Get status class
    const statusClass = [
        "pending",
        "processing",
        "shipped",
        "delivered",
        "cancelled"
    ].includes(status) ? status : "";

    // Format status text
    const formattedStatus = status.charAt(0).toUpperCase() + status.slice(1);

    return `
        <tr id="order-${orderId}">
            <td>${orderId}</td>
            <td>${orderDate}</td>
            <td>${formattedTotal}</td>

            <td>
                <span class="order-status ${statusClass}">
                    ${formattedStatus}
                </span>
            </td>

            <td>
                <a href="#"
                   class="view"
                   onclick="handleDetails(${orderId}, this); return false;">
                    View Details
                </a>
            </td>
        </tr>
    `;
}

// Make handleDetails available for HTML onclick
window.handleDetails = handleDetails;

export default createRow;