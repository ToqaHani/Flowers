// ==========================================
// WARD CART CONFIGURATION
// ==========================================

const WARD_CART_KEY = "bloomyCart";

const WARD_RETURN_KEY = "wardReturnUrl";

const WARD_PENDING_CART_KEY = "wardPendingCartItem";


const WARD_API_BASE_URL =
    "http://127.0.0.1:8000/Back-End/server.php";


const WARD_API_PUBLIC_URL =
    "http://127.0.0.1:8000/Back-End/public";


// ==========================================
// AUTH MODAL STYLES
// ==========================================

function addWardAuthStyles() {

    if (document.getElementById("ward-auth-styles")) {
        return;
    }


    const style = document.createElement("style");

    style.id = "ward-auth-styles";


    style.textContent = `

        .ward-auth-overlay {
            position: fixed;
            inset: 0;
            background: rgba(40, 25, 30, 0.55);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            padding: 20px;
            animation: wardFadeIn 0.25s ease;
        }

        .ward-auth-modal {
            position: relative;
            background: #fcf8f2;
            width: 100%;
            max-width: 430px;
            padding: 45px 35px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
            animation: wardSlideIn 0.3s ease;
        }

        .ward-auth-close {
            position: absolute;
            top: 15px;
            right: 18px;
            border: none;
            background: transparent;
            color: #45343a;
            font-size: 27px;
            cursor: pointer;
        }

        .ward-auth-icon {
            font-size: 42px;
            color: #ad6876;
            margin-bottom: 15px;
        }

        .ward-auth-modal h2 {
            color: #45343a;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .ward-auth-modal p {
            color: #77676d;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .ward-auth-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ward-auth-btn {
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .ward-login-btn {
            background: #ad6876;
            color: white;
            border: 1px solid #ad6876;
        }

        .ward-login-btn:hover {
            background: #945563;
        }

        .ward-register-btn {
            background: transparent;
            color: #ad6876;
            border: 1px solid #ad6876;
        }

        .ward-register-btn:hover {
            background: #f2dee0;
        }

        @keyframes wardFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes wardSlideIn {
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
// CHECK LOGIN
// ==========================================

async function checkWardLogin() {

    try {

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
            return false;
        }


        const result = await response.json();


        return response.ok && result.success === true;


    } catch (error) {

        console.error("Login check failed:", error);


        throw new Error(
            "Could not verify your login. Please try again."
        );

    }

}


// ==========================================
// CLOSE AUTH MODAL
// ==========================================

function closeWardAuthModal() {

    const modal = document.getElementById(
        "ward-auth-overlay"
    );


    if (modal) {
        modal.remove();
    }


    document.body.style.overflow = "";


    // Remove pending product.

    sessionStorage.removeItem(WARD_PENDING_CART_KEY);

}


// ==========================================
// REDIRECT TO AUTH PAGE
// ==========================================

function redirectToWardLogin(tab = "login") {

    sessionStorage.setItem(
        WARD_RETURN_KEY,
        window.location.href
    );


    window.location.href = `auth.php?tab=${tab}`;

}


// ==========================================
// SHOW AUTH MODAL
// ==========================================

function showWardAuthModal() {

    if (document.getElementById("ward-auth-overlay")) {
        return;
    }


    addWardAuthStyles();


    const overlay = document.createElement("div");

    overlay.id = "ward-auth-overlay";

    overlay.className = "ward-auth-overlay";


    overlay.innerHTML = `

        <div class="ward-auth-modal">

            <button
                type="button"
                class="ward-auth-close"
                aria-label="Close">

                &times;

            </button>


            <div class="ward-auth-icon">
                ♡
            </div>


            <h2>Welcome to Ward!</h2>


            <p>
                Please login or register
                to continue shopping and add products
                to your cart.
            </p>


            <div class="ward-auth-buttons">

                <button
                    type="button"
                    class="ward-auth-btn ward-login-btn">

                    Login

                </button>


                <button
                    type="button"
                    class="ward-auth-btn ward-register-btn">

                    Register

                </button>

            </div>

        </div>

    `;


    document.body.appendChild(overlay);

    document.body.style.overflow = "hidden";


    // Close button.

    overlay.querySelector(".ward-auth-close")
        .addEventListener("click", closeWardAuthModal);


    // Login button.

    overlay.querySelector(".ward-login-btn")
        .addEventListener("click", () => {

            redirectToWardLogin("login");

        });


    // Register button.

    overlay.querySelector(".ward-register-btn")
        .addEventListener("click", () => {

            redirectToWardLogin("register");

        });


    // Close when clicking outside.

    overlay.addEventListener("click", event => {

        if (event.target === overlay) {

            closeWardAuthModal();

        }

    });


    // Close with Escape.

    function handleEscape(event) {

        if (event.key === "Escape") {

            closeWardAuthModal();

            document.removeEventListener(
                "keydown",
                handleEscape
            );

        }

    }


    document.addEventListener("keydown", handleEscape);

}


// ==========================================
// GET CART
// ==========================================

function getWardCart() {

    try {

        const value = JSON.parse(

            localStorage.getItem(WARD_CART_KEY) || "[]"

        );


        return Array.isArray(value) ? value : [];


    } catch {

        return [];

    }

}


// ==========================================
// SAVE CART
// ==========================================

function saveWardCart(cart) {

    localStorage.setItem(

        WARD_CART_KEY,

        JSON.stringify(cart)

    );


    updateWardCartCount();

}


// ==========================================
// CART COUNT
// ==========================================

function getWardCartCount() {

    return getWardCart().reduce(

        (total, item) => {

            return total +

                Math.max(0, Number(item.quantity) || 0);

        },

        0

    );

}


function updateWardCartCount() {

    const count = getWardCartCount();


    document.querySelectorAll("#cart-count").forEach(element => {

        element.textContent = String(count);

    });

}


// ==========================================
// RESOLVE IMAGE
// ==========================================

function resolveWardImage(imagePath) {

    if (!imagePath) {
        return "";
    }


    const value = String(imagePath).trim();


    // External image URL.

    if (/^https?:\/\//i.test(value)) {

        return value;

    }


    // Uploaded flower images.

    if (value.startsWith("/uploads/flowers/")) {

        return `${WARD_API_PUBLIC_URL}${value}`;

    }


    // Absolute server paths.

    if (value.startsWith("/")) {

        return `http://127.0.0.1:8000${value}`;

    }


    // Relative image paths.

    return new URL(

        value,

        window.location.href

    ).toString();

}


// ==========================================
// FORMAT PRICE
// ==========================================

function formatWardPrice(value) {

    return `${Number(value || 0).toLocaleString("en-EG", {

        maximumFractionDigits: 2

    })} EGP`;

}


// ==========================================
// ADD PRODUCT TO CART
// ==========================================

async function addWardCartItem(product, quantity = 1) {

    const productId = Number(

        product.flower_id ??

        product.id ??

        product.product_id

    );


    const amount = Number(quantity);


    // ==========================================
    // CHECK PRODUCT ID
    // ==========================================

    if (!Number.isInteger(productId) || productId < 1) {

        throw new Error(
            "This product does not have a valid product ID."
        );

    }


    // ==========================================
    // CHECK QUANTITY
    // ==========================================

    if (!Number.isInteger(amount) || amount < 1) {

        throw new Error(
            "Please select a valid quantity."
        );

    }


    // ==========================================
    // CHECK LOGIN
    // ==========================================

    const isLoggedIn = await checkWardLogin();


    if (!isLoggedIn) {

        // Save product for after login.

        sessionStorage.setItem(

            WARD_PENDING_CART_KEY,

            JSON.stringify({

                productId: productId,

                quantity: amount

            })

        );


        showWardAuthModal();


        return false;

    }


    // ==========================================
    // CHECK STOCK
    // ==========================================

    const availableStock = Number(product.stock ?? 0);


    if (!Number.isInteger(availableStock) || availableStock < 1) {

        throw new Error(
            "This product is currently out of stock."
        );

    }


    const cart = getWardCart();


    // Find existing product.

    const existing = cart.find(item => {

        return Number(

            item.id ??

            item.product_id ??

            item.flower_id

        ) === productId;

    });


    const currentQuantity = Number(

        existing?.quantity || 0

    );


    // Check requested quantity against stock.

    if (currentQuantity + amount > availableStock) {

        throw new Error(

            `Only ${availableStock} item(s) are available in stock.`

        );

    }


    // ==========================================
    // CREATE CART ITEM
    // ==========================================

    const cartItem = {

        id: productId,

        product_id: productId,

        flower_id: productId,

        name: String(product.name || "Product"),

        category: String(product.category || ""),

        price: Number(product.price || 0),

        image: String(product.image || ""),

        stock: availableStock,

        quantity: currentQuantity + amount

    };


    // ==========================================
    // UPDATE CART
    // ==========================================

    if (existing) {

        Object.assign(existing, cartItem);

    } else {

        cart.push(cartItem);

    }


    saveWardCart(cart);


    // Clear pending product after successful addition.

    sessionStorage.removeItem(WARD_PENDING_CART_KEY);


    return cart;

}


// ==========================================
// INITIALIZE
// ==========================================

updateWardCartCount();