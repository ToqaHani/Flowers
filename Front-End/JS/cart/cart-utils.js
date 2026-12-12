// Shared cart helpers used by all user pages.

const WARD_CART_KEY = "bloomyCart";

const WARD_API_BASE_URL =
    "http://127.0.0.1:8000/Back-End/server.php";

const WARD_API_PUBLIC_URL =
    "http://127.0.0.1:8000/Back-End/public";


// Check if user is logged in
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


// Redirect user to login page
function redirectToWardLogin() {

    window.location.href = "auth.html";

}


// Get cart from localStorage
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


// Save cart
function saveWardCart(cart) {

    localStorage.setItem(
        WARD_CART_KEY,
        JSON.stringify(cart)
    );

    updateWardCartCount();

}


// Get total cart items
function getWardCartCount() {

    return getWardCart().reduce(
        (total, item) =>
            total + Math.max(0, Number(item.quantity) || 0),
        0
    );

}


// Update cart count
function updateWardCartCount() {

    const count = getWardCartCount();

    document.querySelectorAll("#cart-count").forEach(element => {

        element.textContent = String(count);

    });

}


// Resolve image path
function resolveWardImage(imagePath) {

    if (!imagePath) {
        return "";
    }

    const value = String(imagePath).trim();

    // External image URL
    if (/^https?:\/\//i.test(value)) {
        return value;
    }

    // Uploaded images
    if (value.startsWith("/uploads/flowers/")) {
        return `${WARD_API_PUBLIC_URL}${value}`;
    }

    // Other absolute paths
    if (value.startsWith("/")) {
        return `http://127.0.0.1:8000${value}`;
    }

    // Relative image paths
    return new URL(value, window.location.href).toString();

}


// Format price
function formatWardPrice(value) {

    return `${Number(value || 0).toLocaleString("en-EG", {
        maximumFractionDigits: 2
    })} EGP`;

}


// Add product to cart
async function addWardCartItem(product, quantity = 1) {

    // Check login first
    const isLoggedIn = await checkWardLogin();

    if (!isLoggedIn) {

        alert("Please login first to add products to your cart.");

        redirectToWardLogin();

        return false;

    }


    const productId = Number(
        product.flower_id ?? product.id ?? product.product_id
    );

    const amount = Math.max(
        1,
        Number(quantity) || 1
    );

    const availableStock = Number(product.stock ?? 0);


    if (!Number.isInteger(productId) || productId < 1) {

        throw new Error(
            "This product does not have a valid product ID."
        );

    }


    if (availableStock < 1) {

        throw new Error(
            "This product is currently out of stock."
        );

    }


    const cart = getWardCart();

    const existing = cart.find(
        item => Number(item.id ?? item.product_id) === productId
    );

    const currentQuantity = Number(
        existing?.quantity || 0
    );


    if (currentQuantity + amount > availableStock) {

        throw new Error(
            `Only ${availableStock} item(s) are available in stock.`
        );

    }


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


    if (existing) {

        Object.assign(existing, cartItem);

    } else {

        cart.push(cartItem);

    }


    saveWardCart(cart);

    return cart;

}


// Update cart count when page loads
updateWardCartCount();