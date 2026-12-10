import hideDetails from "./hideDetails.js";
import viewDetails from "./viewDetails.js";
let orders = [];
async function loadOrders() {
    let response = await fetch(new URL('../../db.json', import.meta.url));
    orders = await response.json();
    Filter('all');
}

loadOrders();
function handleDetails(orderId, a) {
    let order = orders.find(order => order.id == orderId);
    if (a.innerText == "View Details") {
        viewDetails(order);
        a.innerText = "Hide Details";
    }
    else {
        hideDetails(order);
        a.innerText = "View Details";
    }
}
window.handleDetails = handleDetails;
export default handleDetails;