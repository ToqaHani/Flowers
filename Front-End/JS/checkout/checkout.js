const SHIPPING = 50;

const checkoutForm = document.getElementById("checkout-form");
const checkoutItems = document.getElementById("checkout-items");

const customerName = document.getElementById("name");
const customerEmail = document.getElementById("email");
const customerPhone = document.getElementById("phone");

const checkoutMessage = document.getElementById("checkout-message");
const placeOrderButton = document.getElementById("place-order-btn");

let isSubmittingOrder = false;
let orderPlacedSuccessfully = false;


// ================= PAYMENT COPY STATE =================

let selectedPaymentMethod = "";
let paymentCopied = false;


// Check if Place Order can be enabled
function updatePlaceOrderButton() {

    if (orderPlacedSuccessfully || isSubmittingOrder) {

        placeOrderButton.disabled = true;

        return;

    }

    const canPlaceOrder =
        selectedPaymentMethod === "cash" ||
        (
            ["credit", "insta"].includes(selectedPaymentMethod) &&
            paymentCopied
        );

    placeOrderButton.disabled = !canPlaceOrder;

}


// Reset copy status when payment method changes
window.resetPaymentCopyState = function(type) {

    selectedPaymentMethod = type;

    paymentCopied = false;

    updatePlaceOrderButton();

};


// Called after successful copy
window.markPaymentCopied = function() {

    paymentCopied = true;

    updatePlaceOrderButton();

};


// ================= PAYMENT METHOD CHANGE =================

checkoutForm.addEventListener("change", event => {

    if (event.target.name === "payment") {

        const newPaymentMethod = event.target.value;

        if (newPaymentMethod !== selectedPaymentMethod) {

            selectedPaymentMethod = newPaymentMethod;

            paymentCopied = false;

        }

        updatePlaceOrderButton();

    }

});


// ================= ESCAPE HTML =================

function escapeCheckoutHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);

}


// ================= RENDER CHECKOUT SUMMARY =================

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


// ================= LOAD CUSTOMER PROFILE =================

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
            result.error ||
            result.message ||
            "Could not load your profile."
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


// ================= SHOW CHECKOUT MESSAGE =================

function showCheckoutMessage(message, type) {

    checkoutMessage.textContent = message;

    checkoutMessage.className =
        `checkout-message ${type}`;

}


// ================= POPUP STYLES =================

function addPopupStyles() {

    if (document.getElementById("ward-popup-styles")) return;

    const style = document.createElement("style");

    style.id = "ward-popup-styles";

    style.textContent = `

        .success-overlay,
        .empty-cart-overlay {

            position: fixed;
            inset: 0;
            background: rgba(69, 52, 58, 0.65);

            display: flex;
            justify-content: center;
            align-items: center;

            z-index: 99999;
            padding: 20px;

        }


        .success-popup,
        .empty-cart-popup {

            background: #fcf8f2;

            width: 100%;
            max-width: 420px;

            padding: 35px 25px;

            border-radius: 15px;

            text-align: center;

            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);

            animation: popupAppear 0.3s ease;

        }


        .success-icon,
        .empty-cart-icon {

            width: 65px;
            height: 65px;

            border-radius: 50%;

            display: flex;
            justify-content: center;
            align-items: center;

            margin: 0 auto 20px;

            font-size: 32px;
            font-weight: bold;

        }


        .success-icon {

            background: #e4efdf;
            color: #3f6740;

        }


        .empty-cart-icon {

            background: #f2dee0;
            color: #ad6876;

        }


        .success-popup h2,
        .empty-cart-popup h2 {

            color: #ad6876;
            margin-bottom: 12px;

        }


        .success-popup p,
        .empty-cart-popup p {

            color: #45343a;
            line-height: 1.6;
            margin-bottom: 20px;

        }


        .success-popup button,
        .empty-cart-popup button {

            width: 100%;
            padding: 13px;

            background: #ad6876;
            color: white;

            border: none;
            border-radius: 8px;

            cursor: pointer;
            font-weight: bold;

        }


        .success-popup button:hover,
        .empty-cart-popup button:hover {

            background: #965562;

        }


        @keyframes popupAppear {

            from {
                opacity: 0;
                transform: scale(0.85);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }

        }

    `;

    document.head.appendChild(style);

}


// ================= SUCCESS POPUP =================

function showOrderSuccessPopup(orderId) {

    addPopupStyles();

    const overlay = document.createElement("div");

    overlay.className = "success-overlay";

    overlay.innerHTML = `

        <div class="success-popup">

            <div class="success-icon">✓</div>

            <h2>Order Placed Successfully!</h2>

            <p>

                Thank you for shopping with Ward!

                Your order #${escapeCheckoutHTML(orderId)}
                has been placed successfully.

            </p>

            <button type="button" id="view-orders-btn">

                View My Orders

            </button>

        </div>

    `;

    document.body.appendChild(overlay);


    document.getElementById("view-orders-btn")
        .addEventListener("click", function() {

            window.location.href = "myorders.php";

        });

}


// ================= EMPTY CART POPUP =================

function showEmptyCartPopup() {

    addPopupStyles();

    document.body.style.overflow = "hidden";

    const overlay = document.createElement("div");

    overlay.className = "empty-cart-overlay";

    overlay.innerHTML = `

        <div class="empty-cart-popup">

            <div class="empty-cart-icon">!</div>

            <h2>Your Cart is Empty!</h2>

            <p>

                You don't have any products in your cart.
                Continue shopping and add some beautiful flowers!

            </p>

            <button type="button" id="go-home-btn">

                Go to Home

            </button>

        </div>

    `;

    document.body.appendChild(overlay);


    document.addEventListener("keydown", function(event) {

        if (event.key === "Escape") {

            event.preventDefault();
            event.stopImmediatePropagation();

        }

    }, true);


    overlay.addEventListener("click", function(event) {

        if (event.target === overlay) {

            event.preventDefault();
            event.stopPropagation();

        }

    });


    document.getElementById("go-home-btn")
        .addEventListener("click", function() {

            window.location.href = "home.php";

        });

}


// ================= PLACE ORDER =================

checkoutForm.addEventListener("submit", async event => {

    event.preventDefault();

    if (isSubmittingOrder || orderPlacedSuccessfully) return;


    const cart = getWardCart();

    if (!cart.length) {

        showEmptyCartPopup();

        return;

    }


    const paymentMethodValue = new FormData(checkoutForm)
        .get("payment");


    // ================= CHECK PAYMENT COPY =================

    if (
        ["credit", "insta"].includes(paymentMethodValue) &&
        !paymentCopied
    ) {

        showCheckoutMessage(
            "Please copy the payment number before placing your order.",
            "error"
        );

        return;

    }


    if (paymentMethodValue !== selectedPaymentMethod) {

        showCheckoutMessage(
            "Please select your payment method again.",
            "error"
        );

        return;

    }


    isSubmittingOrder = true;

    updatePlaceOrderButton();

    placeOrderButton.textContent = "Placing order...";


    try {

        const fullName = customerName.value.trim();

        const email = customerEmail.value.trim().toLowerCase();

        const phone = customerPhone.value.trim();

        const address = document.getElementById("address").value.trim();

        const city = document.getElementById("city").value.trim();


        // ================= VALIDATION =================

        if (!fullName) {
            throw new Error("Please enter your full name.");
        }

        if (!email) {
            throw new Error("Please enter your email.");
        }

        if (!customerEmail.checkValidity()) {
            throw new Error("Please enter a valid email address.");
        }

        if (!phone || !address || !city) {

            throw new Error(
                "Please complete your phone number and delivery address."
            );

        }

        if (!["credit", "cash", "insta"].includes(paymentMethodValue)) {

            throw new Error("Please select a payment method.");

        }


        // ================= PREPARE ORDER DATA =================

        const payload = {

            fullName: fullName,

            email: email,

            paymentMethod: paymentMethodValue,

            address: `${address}, ${city}`,

            phone: phone,

            items: cart.map(item => ({

                flower_id: Number(
                    item.flower_id ?? item.id ?? item.product_id
                ),

                quantity: Number(item.quantity)

            }))

        };


        // ================= VALIDATE CART ITEMS =================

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


        // ================= CREATE ORDER =================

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


        // ================= ORDER SUCCESS =================

        orderPlacedSuccessfully = true;

        saveWardCart([]);

        renderCheckoutSummary();


        placeOrderButton.textContent = "Order Placed";

        placeOrderButton.disabled = true;


        showOrderSuccessPopup(result.order_id);

    }


    catch (error) {

        showCheckoutMessage(
            error.message || "Something went wrong.",
            "error"
        );

    }


    finally {

        isSubmittingOrder = false;

        if (!orderPlacedSuccessfully) {

            placeOrderButton.textContent = "Place Order";

            updatePlaceOrderButton();

        }

    }

});


// ================= INITIALIZE CHECKOUT =================

async function initializeCheckout() {

    // Disable button until payment method is selected
    placeOrderButton.disabled = true;


    const cart = getWardCart();

    if (!cart.length) {

        showEmptyCartPopup();

        return;

    }


    try {

        const profileLoaded = await loadCustomerProfile();

        if (!profileLoaded) return;


        renderCheckoutSummary();


        // Get initially selected payment method
        const selectedPayment = new FormData(checkoutForm)
            .get("payment");


        if (selectedPayment) {

            selectedPaymentMethod = selectedPayment;

            paymentCopied = false;

        }


        updatePlaceOrderButton();

    }

    catch (error) {

        showCheckoutMessage(
            error.message,
            "error"
        );

    }

}


initializeCheckout();