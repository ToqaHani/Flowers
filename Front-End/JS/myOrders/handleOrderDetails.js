import openOrderDetailsModal from "./openOrderDetailsModal.js";

const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

async function handleOrderDetails(orderId, button) {

    button.innerText = "Loading...";
    button.style.pointerEvents = "none";

    try {

        const response = await fetch(
            `${API_URL}?action=orderDetails&order_id=${orderId}`,
            {
                method: "GET",
                credentials: "include",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        const result = await response.json();

        if (response.status === 401) {
            window.location.href = "auth.php?tab=login";
            return;
        }

        if (!response.ok) {
            throw new Error(result.error || "Failed to load order details.");
        }

        if (!result.order || !Array.isArray(result.items)) {
            throw new Error("Invalid order details response.");
        }

        openOrderDetailsModal(orderId, result.items);

    } catch (error) {

        console.error("Error loading order details:", error);

        alert("Failed to load order details. Please try again.");

    } finally {

        button.innerText = "View Details";
        button.style.pointerEvents = "auto";
    }
}

window.handleOrderDetails = handleOrderDetails;

export default handleOrderDetails;