const SHIPPING = 0;

const cartItemsContainer = document.getElementById("cart-items");
const emptyCartMessage = document.getElementById("empty-cart");
const checkoutPanel = document.getElementById("checkout-panel");
const checkoutForm = document.getElementById("checkout-form");
const checkoutMessage = document.getElementById("checkout-message");
const placeOrderButton = document.getElementById("place-order-btn");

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


// Open checkout
document.getElementById("checkout").addEventListener("click", () => {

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

    checkoutPanel.hidden = false;

    checkoutMessage.textContent = "";

    checkoutMessage.className = "checkout-message";

    checkoutPanel.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });

});


// Close checkout
document.getElementById("checkout-close").addEventListener("click", () => {

    checkoutPanel.hidden = true;

});


// Create order
checkoutForm.addEventListener("submit", async event => {

    event.preventDefault();

    const cart = getWardCart();

    if (!cart.length) return;

    const form = new FormData(checkoutForm);

    const payload = {

        paymentMethod: String(form.get("paymentMethod") || ""),

        address: String(form.get("address") || "").trim(),

        phone: String(form.get("phone") || "").trim(),

        items: cart.map(item => ({

            flower_id: Number(item.flower_id ?? item.id ?? item.product_id),

            quantity: Number(item.quantity)

        }))

    };


    // Validate payment method
    if (!["credit", "cash", "insta"].includes(payload.paymentMethod)) {

        checkoutMessage.textContent = "Please choose a valid payment method.";

        checkoutMessage.className = "checkout-message error";

        return;
    }


    placeOrderButton.disabled = true;

    placeOrderButton.textContent = "Placing order...";

    checkoutMessage.textContent = "";

    checkoutMessage.className = "checkout-message";


    try {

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


        if (!response.ok) {

            if (response.status === 401) {

                throw new Error("Please login before placing an order.");

            }

            throw new Error(
                result.error || "Could not place your order."
            );

        }


        const orderId = result.order_id;

        const subtotal = cart.reduce((sum, item) => {

            return sum + Number(item.price) * Number(item.quantity);

        }, 0);

        const total = subtotal + SHIPPING;


        // Clear cart after successful order
        saveWardCart([]);

        renderCart();

        checkoutForm.reset();


        checkoutMessage.className = "checkout-message success";

        checkoutMessage.textContent =
            `Thank you! Your order #${orderId} has been placed. Total: ${formatWardPrice(total)}.`;


        placeOrderButton.textContent = "Order Placed";

    }

    catch (error) {

        checkoutMessage.className = "checkout-message error";

        checkoutMessage.textContent = error.message;

    }

    finally {

        placeOrderButton.disabled = false;

        if (!checkoutMessage.classList.contains("success")) {

            placeOrderButton.textContent = "Place Order";

        }

    }

});


// Initial render
renderCart();