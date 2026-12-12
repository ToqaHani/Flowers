import createDetailedRow from "./createDetailedRow.js";

function viewDetails(orderId, items) {

    const row = document.getElementById(`order-${orderId}`);

    if (!row) {
        return;
    }

    // Remove old details if they exist
    const oldDetails = document.getElementById(`details-${orderId}`);

    if (oldDetails) {
        oldDetails.remove();
    }

    // Display order details
    row.insertAdjacentHTML(
        "afterend",
        createDetailedRow(orderId, items)
    );
}

window.viewDetails = viewDetails;

export default viewDetails;