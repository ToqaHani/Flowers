import handleDetails from "./handleDetails.js";
function createRow(order) {
    return (`
                <tr id="order-${order.id}">
                <td>${order.id}</td>
                <td>${order.date}</td>
                <td>$${order.total}</td>
                <td>${order.status}</td>
                <td>
                    <a href="#" class="view" onclick="handleDetails(${order.id},this)">View Details</a>
                </td>
            </tr>
                `);
}
export default createRow;