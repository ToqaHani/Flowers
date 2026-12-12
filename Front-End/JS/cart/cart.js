const SHIPPING = 0;

const cartItemsContainer = document.getElementById("cart-items");
const emptyCartMessage = document.getElementById("empty-cart");
const checkoutButton = document.getElementById("checkout");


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

        const price = Number(item.price);
        const quantity = Number(item.quantity);
        const stock = Number(item.stock ?? 99);

        const validPrice = Number.isFinite(price) && price >= 0
            ? price
            : 0;

        const validQuantity = Number.isInteger(quantity) && quantity > 0
            ? quantity
            : 1;

        const validStock = Number.isFinite(stock) && stock >= 0
            ? stock
            : 99;

        const lineTotal = validPrice * validQuantity;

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
                ${formatWardPrice(validPrice)}
            </span>

            <div class="quantity-control">

                <button type="button" class="minus">−</button>

                <span>${validQuantity}</span>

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


        minusButton.disabled = validQuantity <= 1;

        plusButton.disabled = validQuantity >= validStock;


        // Decrease quantity
        minusButton.addEventListener("click", () => {

            const updated = getWardCart();

            if (!updated[index]) return;

            const currentQuantity = Number(updated[index].quantity);

            if (currentQuantity > 1) {

                updated[index].quantity = currentQuantity - 1;

                saveWardCart(updated);

                renderCart();

            }

        });


        // Increase quantity
        plusButton.addEventListener("click", () => {

            const updated = getWardCart();

            if (!updated[index]) return;

            const currentQuantity = Number(updated[index].quantity);
            const currentStock = Number(updated[index].stock ?? 99);

            if (currentQuantity >= currentStock) {

                alert(`Only ${currentStock} item(s) are available.`);

                return;

            }

            updated[index].quantity = currentQuantity + 1;

            saveWardCart(updated);

            renderCart();

        });


        // Remove product
        removeButton.addEventListener("click", () => {

            const updated = getWardCart();

            if (!updated[index]) return;

            updated.splice(index, 1);

            saveWardCart(updated);

            renderCart();

        });


        cartItemsContainer.appendChild(row);

    });


    // Update summary
    const shipping = cart.length > 0 ? SHIPPING : 0;

    document.getElementById("subtotal").textContent =
        formatWardPrice(subtotal);

    document.getElementById("shipping").textContent =
        formatWardPrice(shipping);

    document.getElementById("total").textContent =
        formatWardPrice(subtotal + shipping);


    updateWardCartCount();

}


// Go to Checkout page
checkoutButton.addEventListener("click", () => {

    const cart = getWardCart();

    if (cart.length === 0) {

        alert("Your cart is empty!");

        return;

    }


    const missingProductId = cart.some(item => {

        const productId = Number(
            item.flower_id ?? item.id ?? item.product_id
        );

        return !Number.isInteger(productId) || productId <= 0;

    });


    if (missingProductId) {

        alert("Please remove outdated products and add them again from the shop.");

        return;

    }


    window.location.href = "checkout.html";

});


// Initial render
renderCart();