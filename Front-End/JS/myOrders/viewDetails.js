import createDetailedRow from "./createDetailedRow.js";

function viewDetails(order) {
    let row = document.getElementById(`order-${order.id}`);
    row.insertAdjacentHTML("afterend", createDetailedRow(order));
}
window.viewDetails = viewDetails
export default viewDetails;