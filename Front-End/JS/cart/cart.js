// ==========================================
// CART SETTINGS
// ==========================================

const SHIPPING = 0;

const cartItemsContainer = document.getElementById("cart-items");
const emptyCartMessage = document.getElementById("empty-cart");
const checkoutButton = document.getElementById("checkout");

let wasCartEmpty = null;


// ==========================================
// ESCAPE HTML
// ==========================================

function escapeCartHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => {

        const entities = {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        };

        return entities[char];

    });

}


// ==========================================
// EMPTY CART POPUP STYLES
// ==========================================

function addEmptyCartPopupStyles() {

    if (document.getElementById("empty-cart-popup-styles")) {
        return;
    }

    const style = document.createElement("style");

    style.id = "empty-cart-popup-styles";

    style.textContent = `

        .empty-cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(69, 52, 58, 0.55);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            padding: 20px;
            animation: emptyFadeIn 0.3s ease;
        }

        .empty-cart-modal {
            position: relative;
            width: 100%;
            max-width: 430px;
            padding: 45px 35px;
            background: #fcf8f2;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
            animation: emptySlideIn 0.35s ease;
        }

        .empty-cart-close {
            position: absolute;
            top: 15px;
            right: 18px;
            border: none;
            background: none;
            color: #45343a;
            font-size: 28px;
            cursor: pointer;
        }

        .empty-cart-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #f2dee0;
            color: #ad6876;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .empty-cart-modal h2 {
            color: #45343a;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .empty-cart-modal p {
            color: #78666c;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .empty-cart-continue {
            width: 100%;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            background: #ad6876;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .empty-cart-continue:hover {
            background: #45343a;
            transform: translateY(-2px);
        }

        @keyframes emptyFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes emptySlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

    `;

    document.head.appendChild(style);

}


// ==========================================
// SHOW EMPTY CART POPUP
// ==========================================

function showEmptyCartPopup() {

    if (document.getElementById("empty-cart-overlay")) {
        return;
    }

    addEmptyCartPopupStyles();

    const overlay = document.createElement("div");

    overlay.id = "empty-cart-overlay";
    overlay.className = "empty-cart-overlay";

    overlay.innerHTML = `

        <div class="empty-cart-modal">

            <button
                type="button"
                class="empty-cart-close"
                aria-label="Close">

                &times;

            </button>

            <div class="empty-cart-icon">
                ♡
            </div>

            <h2>Your Cart Is Empty!</h2>

            <p>
                You haven't added any flowers yet.
                Explore our beautiful collection
                and find something special!
            </p>

            <button
                type="button"
                class="empty-cart-continue">

                Continue Shopping

            </button>

        </div>

    `;

    document.body.appendChild(overlay);

    document.body.style.overflow = "hidden";


    // Close popup
    function closePopup() {

        overlay.remove();

        document.body.style.overflow = "";

        document.removeEventListener("keydown", handleEscape);

    }


    // Close button
    overlay.querySelector(".empty-cart-close")
        .addEventListener("click", closePopup);


    // Continue shopping
    overlay.querySelector(".empty-cart-continue")
        .addEventListener("click", () => {

            window.location.href = "shop.php";

        });


    // Click outside popup
    overlay.addEventListener("click", event => {

        if (event.target === overlay) {
            closePopup();
        }

    });


    // Escape key
    function handleEscape(event) {

        if (event.key === "Escape") {
            closePopup();
        }

    }

    document.addEventListener("keydown", handleEscape);

}


// ==========================================
// RENDER CART
// ==========================================

function renderCart() {

    const cart = getWardCart();

    const isEmpty = cart.length === 0;


    // Hide old empty cart message
    if (emptyCartMessage) {
        emptyCartMessage.hidden = true;
    }


    // Show popup when cart becomes empty
    if (isEmpty && wasCartEmpty !== true) {

        showEmptyCartPopup();

    }


    // Close popup if cart has products again
    if (!isEmpty && wasCartEmpty === true) {

        const popup = document.getElementById("empty-cart-overlay");

        if (popup) {
            popup.remove();
            document.body.style.overflow = "";
        }

    }

    wasCartEmpty = isEmpty;


    // Cart header
    const cartHeader = document.querySelector(".cart-header");

    if (cartHeader) {

        cartHeader.style.display = isEmpty ? "none" : "grid";

    }


    // Continue shopping link
    const continueShopping = document.querySelector(".continue-shopping");

    if (continueShopping) {

        continueShopping.hidden = isEmpty;

    }


    // Empty cart
    if (isEmpty) {

        cartItemsContainer.innerHTML = "";

        updateCartSummary(0);

        if (checkoutButton) {
            checkoutButton.disabled = true;
        }

        updateWardCartCount();

        return;

    }


    // Enable checkout
    if (checkoutButton) {
        checkoutButton.disabled = false;
    }


    let subtotal = 0;

    let cartHTML = "";


    // ==========================================
    // DISPLAY CART PRODUCTS
    // ==========================================

    cart.forEach(item => {

        const price = Number(item.price) || 0;

        const quantity = Number(item.quantity) || 1;

        const stock = Number(item.stock ?? 0);

        const itemTotal = price * quantity;

        subtotal += itemTotal;


        const image = resolveWardImage(item.image);

        const productName = escapeCartHTML(item.name);

        const category = escapeCartHTML(item.category);


        cartHTML += `

            <div class="cart-item" data-id="${escapeCartHTML(item.id)}">

                <div class="product-info">

                    <img
                        src="${escapeCartHTML(image)}"
                        alt="${productName}"
                        onerror="this.src='../Images/placeholder.jpg'">

                    <div>

                        <h3>${productName}</h3>

                        <small>${category}</small>

                    </div>

                </div>


                <div class="item-price">
                    ${formatWardPrice(price)}
                </div>


                <div class="quantity-control">

                    <button
                        type="button"
                        class="decrease-btn"
                        data-id="${escapeCartHTML(item.id)}"
                        ${quantity <= 1 ? "disabled" : ""}>

                        −

                    </button>


                    <span>${quantity}</span>


                    <button
                        type="button"
                        class="increase-btn"
                        data-id="${escapeCartHTML(item.id)}"
                        ${stock <= 0 || quantity >= stock ? "disabled" : ""}>

                        +

                    </button>

                </div>


                <div class="item-total">
                    ${formatWardPrice(itemTotal)}
                </div>


                <button
                    type="button"
                    class="remove-btn"
                    data-id="${escapeCartHTML(item.id)}"
                    aria-label="Remove ${productName}">

                    &times;

                </button>

            </div>

        `;

    });


    cartItemsContainer.innerHTML = cartHTML;


    // Update summary
    updateCartSummary(subtotal);


    // Update navbar cart count
    updateWardCartCount();

}


// ==========================================
// UPDATE CART SUMMARY
// ==========================================

function updateCartSummary(subtotal) {

    const shipping = subtotal > 0 ? SHIPPING : 0;

    const total = subtotal + shipping;


    const subtotalElement = document.getElementById("subtotal");

    const shippingElement = document.getElementById("shipping");

    const totalElement = document.getElementById("total");


    if (subtotalElement) {
        subtotalElement.textContent = formatWardPrice(subtotal);
    }

    if (shippingElement) {
        shippingElement.textContent = formatWardPrice(shipping);
    }

    if (totalElement) {
        totalElement.textContent = formatWardPrice(total);
    }

}


// ==========================================
// INCREASE / DECREASE / REMOVE PRODUCTS
// ==========================================

cartItemsContainer.addEventListener("click", event => {

    const button = event.target.closest("button");

    if (!button) {
        return;
    }


    const productId = button.dataset.id;

    if (!productId) {
        return;
    }


    let cart = getWardCart();

    const itemIndex = cart.findIndex(item =>
        String(item.id) === String(productId)
    );

    if (itemIndex === -1) {
        return;
    }


    const item = cart[itemIndex];

    const stock = Number(item.stock ?? 0);


    // ==========================================
    // DECREASE QUANTITY
    // ==========================================

    if (button.classList.contains("decrease-btn")) {

        if (Number(item.quantity) > 1) {

            item.quantity--;

        }

    }


    // ==========================================
    // INCREASE QUANTITY
    // ==========================================

    else if (button.classList.contains("increase-btn")) {

        if (stock <= 0) {

            alert("This product is currently out of stock.");

            return;

        }


        if (Number(item.quantity) < stock) {

            item.quantity++;

        } else {

            alert(`Only ${stock} items are available in stock.`);

            return;

        }

    }


    // ==========================================
    // REMOVE PRODUCT
    // ==========================================

    else if (button.classList.contains("remove-btn")) {

        cart.splice(itemIndex, 1);

    }


    // Save changes
    saveWardCart(cart);

    renderCart();

});


// ==========================================
// CHECKOUT
// ==========================================

if (checkoutButton) {

    checkoutButton.addEventListener("click", () => {

        const cart = getWardCart();


        // Check empty cart
        if (cart.length === 0) {

            showEmptyCartPopup();

            return;

        }


        // Validate products
        for (const item of cart) {

            const productId = Number(item.id);

            const quantity = Number(item.quantity);

            const stock = Number(item.stock ?? 0);


            if (!Number.isInteger(productId) || productId <= 0) {

                alert("One of the products in your cart is invalid.");

                return;

            }


            if (!Number.isInteger(quantity) || quantity <= 0) {

                alert("Please check the product quantities.");

                return;

            }


            if (stock <= 0 || quantity > stock) {

                alert(`${item.name} does not have enough stock available.`);

                return;

            }

        }


        // Go to checkout
        window.location.href = "checkout.php";

    });

}


// ==========================================
// INITIALIZE CART
// ==========================================

renderCart();