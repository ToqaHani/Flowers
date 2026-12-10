import createRow from './createRow.js';
import clickedBtn from './clickedBtn.js'
let orders = [];
let tableBody = document.getElementById("ordersTable");

async function loadOrders() {
    let response = await fetch(new URL('../../db.json', import.meta.url));
    orders = await response.json();
    Filter('all');
}
loadOrders();

function Filter(status) {
    clickedBtn(status);
    let filteredOrders = status.toLowerCase() == "all" ? orders : orders.filter(order => order.status.toLowerCase() == status);
    if (filteredOrders.length == 0) {
        tableBody.innerHTML = `<tr>
        <td colspan="5">There are no ${status == "all" ? '' : status + ' '} orders yet!</td>
        </tr>`;
    }
    else {
        tableBody.innerHTML = filteredOrders.map(order => createRow(order)).join("");
    }
}

window.Filter = Filter;
export default Filter;
Filter('all');