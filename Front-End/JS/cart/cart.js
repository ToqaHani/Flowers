const SHIPPING = 0;

const cartItemsContainer = document.getElementById("cart-items");
const emptyCartMessage = document.getElementById("empty-cart");
const checkoutPanel = document.getElementById("checkout-panel");
const checkoutForm = document.getElementById("checkout-form");
const checkoutMessage = document.getElementById("checkout-message");
const placeOrderButton = document.getElementById("place-order-btn");
const checkoutButton = document.getElementById("checkout");

const customerName = document.getElementById("customer-name");
const customerEmail = document.getElementById("customer-email");
const customerPhone = document.getElementById("customer-phone");
const customerAddress = document.getElementById("customer-address");

let isSubmittingOrder = false;


// Escape HTML
function escapeCartHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);

}


// Display cart products
function renderCart() {

    const cart = getWardCart();

    cartItemsContainer.innerHTML = "";

    emptyCartMessage.hidden = cart.length > 0;

    let subtotal = 0;

    cart.forEach((item, index) => {

        const price = Number(item.price) || 0;
        const quantity = Number(item.quantity) || 1;
        const stock = Number(item.stock ?? 99);

        const lineTotal = price * quantity;

        subtotal += lineTotal;

        const row = document.createElement("div");

        row.className = "cart-item";

        row.innerHTML = `
            <div class="product-info">

                <img
                    src="${escapeCartHTML(resolveWardImage(item.image))}"
                    alt="${escapeCartHTML(item.name)}"
                    onerror="this.style.display='none'"
                >

                <div>
                    <h3>${escapeCartHTML(item.name)}</h3>
                    <small>${escapeCartHTML(item.category || "Ward Collection")}</small>
                </div>

            </div>

            <span class="item-price">
                ${formatWardPrice(price)}
            </span>

            <div class="quantity-control">

                <button type="button" class="minus">−</button>

                <span>${quantity}</span>

                <button type="button" class="plus">+</button>

            </div>

            <strong class="item-total">
                ${formatWardPrice(lineTotal)}
            </strong>

            <button type="button" class="remove-btn">×</button>
        `;

        const minusButton = row.querySelector(".minus");
        const plusButton = row.querySelector(".plus");
        const removeButton = row.querySelector(".remove-btn");

        minusButton.disabled = quantity <= 1;
        plusButton.disabled = quantity >= stock;


        // Decrease quantity
        minusButton.addEventListener("click", () => {

            const updated = getWardCart();

            updated[index].quantity--;

            saveWardCart(updated);

            renderCart();

        });


        // Increase quantity
        plusButton.addEventListener("click", () => {

            const updated = getWardCart();

            const currentStock = Number(updated[index].stock ?? 99);

            if (Number(updated[index].quantity) >= currentStock) {

                alert(`Only ${currentStock} item(s) are available.`);

                return;

            }

            updated[index].quantity++;

            saveWardCart(updated);

            renderCart();

        });


        // Remove product
        removeButton.addEventListener("click", () => {

            const updated = getWardCart();

            updated.splice(index, 1);

            saveWardCart(updated);

            renderCart();

        });


        cartItemsContainer.appendChild(row);

    });


    const shipping = cart.length ? SHIPPING : 0;

    document.getElementById("subtotal").textContent =
        formatWardPrice(subtotal);

    document.getElementById("shipping").textContent =
        formatWardPrice(shipping);

    document.getElementById("total").textContent =
        formatWardPrice(subtotal + shipping);

    updateWardCartCount();

}


// Load customer profile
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
            result.error || "Could not load your profile."
        );

    }

    const user = result.user;

    customerName.value = user.full_name || "";
    customerEmail.value = user.email || "";
    customerPhone.value = user.phone || "";
    customerAddress.value = user.address || "";

    return true;

}


// Open checkout
checkoutButton.addEventListener("click", async () => {

    const cart = getWardCart();

    if (cart.length === 0) {

        alert("Your cart is empty!");

        return;

    }

    const missingProductId = cart.some(item =>
        !Number(item.flower_id ?? item.id ?? item.product_id)
    );

    if (missingProductId) {

        alert("Please remove outdated products and add them again from the shop.");

        return;

    }

    checkoutButton.disabled = true;

    try {

        const profileLoaded = await loadCustomerProfile();

        if (!profileLoaded) return;

        checkoutPanel.hidden = false;

        checkoutMessage.textContent = "";

        checkoutMessage.className = "checkout-message";

        checkoutPanel.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    }

    catch (error) {

        alert(error.message);

    }

    finally {

        checkoutButton.disabled = false;

    }

});


// Close checkout
document.getElementById("checkout-close").addEventListener("click", () => {

    checkoutPanel.hidden = true;

});


// Create order
checkoutForm.addEventListener("submit", async event => {

    event.preventDefault();

    if (isSubmittingOrder) return;

    const cart = getWardCart();

    if (!cart.length) return;


    isSubmittingOrder = true;

    placeOrderButton.disabled = true;

    placeOrderButton.textContent = "Checking account...";


    try {

        // Verify login again before creating order
        const profileLoaded = await loadCustomerProfile();

        if (!profileLoaded) return;


        const form = new FormData(checkoutForm);

        const payload = {

            paymentMethod: String(form.get("paymentMethod") || ""),

            address: String(form.get("address") || "").trim(),

            phone: String(form.get("phone") || "").trim(),

            items: cart.map(item => ({

                flower_id: Number(
                    item.flower_id ?? item.id ?? item.product_id
                ),

                quantity: Number(item.quantity)

            }))

        };


        // Validate payment method
        if (!["credit", "cash", "insta"].includes(payload.paymentMethod)) {

            throw new Error("Please choose a valid payment method.");

        }


        // Validate address and phone
        if (!payload.address || !payload.phone) {

            throw new Error(
                "Please enter your phone number and delivery address."
            );

        }


        placeOrderButton.textContent = "Placing order...";

        checkoutMessage.textContent = "";

        checkoutMessage.className = "checkout-message";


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


        if (!response.ok || !result.success) {

            throw new Error(
                result.error || result.message || "Could not place your order."
            );

        }


        const orderId = result.order_id;

        if (!orderId) {

            throw new Error(
                "The order was created, but its number was not returned."
            );

        }


        // Clear cart after successful order
        saveWardCart([]);

        renderCart();

        checkoutForm.reset();

        checkoutPanel.hidden = false;


        // Show success message
        checkoutMessage.className = "checkout-message success";

        checkoutMessage.textContent =
            `Thank you! Your order #${orderId} has been placed successfully.`;

        placeOrderButton.textContent = "Order Placed";

    }

    catch (error) {

        checkoutMessage.className = "checkout-message error";

        checkoutMessage.textContent = error.message;

    }

    finally {

        isSubmittingOrder = false;

        placeOrderButton.disabled = false;

        if (!checkoutMessage.classList.contains("success")) {

            placeOrderButton.textContent = "Place Order";

        }

    }

});


// Initial render
renderCart();