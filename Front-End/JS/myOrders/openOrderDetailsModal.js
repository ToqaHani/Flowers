import createOrderDetails from "./createOrderDetails.js";

function openOrderDetailsModal(orderId, items) {

    const modal = document.getElementById("orderDetailsModal");
    const content = document.getElementById("orderDetailsContent");

    if (!modal || !content) {
        console.error("Order details modal was not found.");
        return;
    }

    content.innerHTML = createOrderDetails(orderId, items);

    modal.classList.add("show");

    document.body.classList.add("modal-open");
}


// Close Popup
function closeOrderDetailsModal() {

    const modal = document.getElementById("orderDetailsModal");

    if (!modal) return;

    modal.classList.remove("show");

    document.body.classList.remove("modal-open");
}


// Close Icon
document.getElementById("closeOrderModal")?.addEventListener(
    "click",
    closeOrderDetailsModal
);


// Close Button
document.getElementById("closeOrderModalBtn")?.addEventListener(
    "click",
    closeOrderDetailsModal
);


// Click Outside Popup
document.getElementById("orderDetailsModal")?.addEventListener(
    "click",
    function (event) {

        if (event.target === this) {
            closeOrderDetailsModal();
        }

    }
);


// Escape Key
document.addEventListener("keydown", function (event) {

    if (event.key === "Escape") {
        closeOrderDetailsModal();
    }

});


export default openOrderDetailsModal;