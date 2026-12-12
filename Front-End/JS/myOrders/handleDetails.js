import hideDetails from "./hideDetails.js";
import viewDetails from "./viewDetails.js";

const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

async function handleDetails(orderId, button) {

    const detailsRow = document.getElementById(`details-${orderId}`);

    // Hide details if already displayed
    if (detailsRow) {
        hideDetails(orderId);
        button.innerText = "View Details";
        return;
    }

    button.innerText = "Loading...";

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
            window.location.href = "auth.html";
            return;
        }

        if (!response.ok) {
            throw new Error(result.error || "Failed to load order details.");
        }

        if (!result.order || !Array.isArray(result.items)) {
            throw new Error("Invalid order details response.");
        }

        viewDetails(orderId, result.items);

        button.innerText = "Hide Details";

    } catch (error) {

        console.error("Error loading order details:", error);

        alert("Failed to load order details. Please try again.");

        button.innerText = "View Details";
    }
}

window.handleDetails = handleDetails;

export default handleDetails;