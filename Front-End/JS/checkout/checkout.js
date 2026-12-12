const SHIPPING = 0;

const checkoutForm = document.getElementById("checkout-form");
const checkoutItems = document.getElementById("checkout-items");

const customerName = document.getElementById("name");
const customerEmail = document.getElementById("email");
const customerPhone = document.getElementById("phone");

const checkoutMessage = document.getElementById("checkout-message");
const placeOrderButton = document.getElementById("place-order-btn");

let isSubmittingOrder = false;


// Escape HTML
function escapeCheckoutHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);

}


// Display cart products
function renderCheckoutSummary() {

    const cart = getWardCart();

    checkoutItems.innerHTML = "";

    let subtotal = 0;

    cart.forEach(item => {

        const price = Number(item.price) || 0;
        const quantity = Number(item.quantity) || 0;

        const lineTotal = price * quantity;

        subtotal += lineTotal;

        const product = document.createElement("div");

        product.className = "order";

        product.innerHTML = `
            <img
                src="${escapeCheckoutHTML(resolveWardImage(item.image))}"
                alt="${escapeCheckoutHTML(item.name)}"
                width="100"
                height="100"
                onerror="this.style.display='none'"
            >

            <div>
                <p>${escapeCheckoutHTML(item.name)}</p>
                <span>
                    ${formatWardPrice(price)} × ${quantity}
                </span>
                <p>
                    ${formatWardPrice(lineTotal)}
                </p>
            </div>
        `;

        checkoutItems.appendChild(product);

    });


    const shipping = cart.length ? SHIPPING : 0;

    document.getElementById("checkout-subtotal").textContent =
        formatWardPrice(subtotal);

    document.getElementById("checkout-shipping").textContent =
        formatWardPrice(shipping);

    document.getElementById("checkout-total").textContent =
        formatWardPrice(subtotal + shipping);

}


// Load logged-in user profile
async function loadCustomerProfile() {

    const response = await fetch(
        `${WARD_API_BASE_URL}?action=myProfile`,
        {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            }
        }
    );


    if (response.status === 401) {

        redirectToWardLogin();

        return false;

    }


    const result = await response.json();

    if (!response.ok || !result.success || !result.user) {

        throw new Error(
            result.error || result.message || "Could not load your profile."
        );

    }


    const user = result.user;

    customerName.value = user.full_name || "";
    customerEmail.value = user.email || "";
    customerPhone.value = user.phone || "";

    document.getElementById("address").value =
        user.address || "";


    return true;

}


// Show message
function showCheckoutMessage(message, type) {

    checkoutMessage.textContent = message;

    checkoutMessage.className =
        `checkout-message ${type}`;

}


// Place order
checkoutForm.addEventListener("submit", async event => {

    event.preventDefault();

    if (isSubmittingOrder) return;


    const cart = getWardCart();

    if (!cart.length) {

        showCheckoutMessage(
            "Your cart is empty.",
            "error"
        );

        return;

    }


    isSubmittingOrder = true;

    placeOrderButton.disabled = true;

    placeOrderButton.textContent = "Placing order...";


    try {

        // Check login
        const profileLoaded = await loadCustomerProfile();

        if (!profileLoaded) return;


        // Get form data
        const form = new FormData(checkoutForm);

        const paymentMethod = String(
            form.get("payment") || ""
        );

        const address = String(
            form.get("address") || ""
        ).trim();

        const city = String(
            form.get("city") || ""
        ).trim();

        const phone = String(
            form.get("phone") || ""
        ).trim();


        // Validate payment
        if (!["credit", "cash", "insta"].includes(paymentMethod)) {

            throw new Error("Please select a payment method.");

        }


        // Validate address
        if (!address || !city || !phone) {

            throw new Error(
                "Please complete your phone number and delivery address."
            );

        }


        // Prepare order
        const payload = {

            paymentMethod: paymentMethod,

            address: `${address}, ${city}`,

            phone: phone,

            items: cart.map(item => ({

                flower_id: Number(
                    item.flower_id ?? item.id ?? item.product_id
                ),

                quantity: Number(item.quantity)

            }))

        };


        // Validate products
        const invalidItems = payload.items.some(item =>
            !Number.isInteger(item.flower_id) ||
            item.flower_id <= 0 ||
            !Number.isInteger(item.quantity) ||
            item.quantity <= 0
        );


        if (invalidItems) {

            throw new Error(
                "Some cart products are invalid. Please return to your cart."
            );

        }


        // Send order to backend
        const response = await fetch(
            `${WARD_API_BASE_URL}?action=createOrder`,
            {
                method: "POST",

                credentials: "include",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },

                body: JSON.stringify(payload)
            }
        );


        const result = await response.json();


        if (response.status === 401) {

            redirectToWardLogin();

            return;

        }


        // Backend returns message and order_id
        if (!response.ok) {

            throw new Error(
                result.error ||
                result.message ||
                "Could not place your order."
            );

        }


        if (!result.order_id) {

            throw new Error(
                "The order number was not returned."
            );

        }


        // Clear cart after successful order
        saveWardCart([]);

        renderCheckoutSummary();


        // Show success
        showCheckoutMessage(
            `Your order #${result.order_id} has been placed successfully!`,
            "success"
        );


        checkoutForm.reset();

        customerName.value = customerName.defaultValue;
        customerEmail.value = customerEmail.defaultValue;

        placeOrderButton.textContent = "Order Placed";

        // Prevent another order from this page
        placeOrderButton.disabled = true;

    }

    catch (error) {

        showCheckoutMessage(
            error.message || "Something went wrong.",
            "error"
        );

    }

    finally {

        isSubmittingOrder = false;

        if (!checkoutMessage.classList.contains("success")) {

            placeOrderButton.disabled = false;

            placeOrderButton.textContent = "Place Order";

        }

    }

});


// Initialize checkout
async function initializeCheckout() {

    const cart = getWardCart();

    if (!cart.length) {

        alert("Your cart is empty!");

        window.location.href = "cart.html";

        return;

    }


    try {

        await loadCustomerProfile();

        renderCheckoutSummary();

    }

    catch (error) {

        showCheckoutMessage(
            error.message,
            "error"
        );

    }

}


initializeCheckout();