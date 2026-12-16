(() => {

    // ==========================================
    // CONFIGURATION
    // ==========================================

    const API_URL = WARD_API_BASE_URL;

    const params = new URLSearchParams(
        window.location.search
    );

    const productId = Number(params.get("id"));


    // ==========================================
    // HTML ELEMENTS
    // ==========================================

    const nameElement = document.getElementById("product-name");

    const descriptionElement = document.getElementById(
        "product-description"
    );

    const categoryElement = document.getElementById(
        "product-family"
    );

    const eyebrowElement = document.getElementById(
        "product-category"
    );

    const priceElement = document.getElementById(
        "product-price"
    );

    const imageElement = document.getElementById(
        "product-image"
    );

    const quantityElement = document.getElementById(
        "quantity"
    );

    const addButton = document.querySelector(
        ".add-cart-btn"
    );

    const stockElement = document.getElementById(
        "product-stock"
    );

    const minusButton = document.getElementById("minus");

    const plusButton = document.getElementById("plus");


    // ==========================================
    // VARIABLES
    // ==========================================

    let currentProduct = null;

    let quantity = 1;

    let isAddingToCart = false;


    // ==========================================
    // SHOW ERROR MESSAGE
    // ==========================================

    function showMessage(message) {

        nameElement.textContent = message;

        descriptionElement.textContent =
            "Please return to the shop and choose another product.";

        stockElement.textContent = "";

        addButton.disabled = true;

        minusButton.disabled = true;

        plusButton.disabled = true;

    }


    // ==========================================
    // RESET ADD BUTTON
    // ==========================================

    function resetAddButton() {

        if (!currentProduct) {
            return;
        }

        if (currentProduct.stock < 1) {

            addButton.textContent = "Out of Stock";

            addButton.disabled = true;

            return;

        }

        addButton.textContent = "♡ Add to Cart";

        addButton.disabled = false;

    }


    // ==========================================
    // SHOW ADDED MESSAGE
    // ==========================================

    function showAddedMessage() {

        addButton.textContent = "✓ Added to Cart";

        addButton.disabled = false;

        setTimeout(() => {

            resetAddButton();

        }, 1500);

    }


    // ==========================================
    // UPDATE QUANTITY
    // ==========================================

    function setQuantity(value) {

        const maximum = Number(currentProduct?.stock ?? 0);

        if (maximum < 1) {

            quantity = 1;

            quantityElement.textContent = "1";

            minusButton.disabled = true;

            plusButton.disabled = true;

            return;

        }


        quantity = Math.min(
            maximum,
            Math.max(1, Number(value) || 1)
        );


        quantityElement.textContent = String(quantity);


        minusButton.disabled = quantity <= 1;

        plusButton.disabled = quantity >= maximum;

    }


    // ==========================================
    // AUTO ADD PENDING PRODUCT AFTER LOGIN
    // ==========================================

    async function addPendingProductAfterLogin() {

        const pendingValue = sessionStorage.getItem(
            WARD_PENDING_CART_KEY
        );

        if (!pendingValue) {
            return;
        }


        let pendingItem;

        try {

            pendingItem = JSON.parse(pendingValue);

        } catch (error) {

            sessionStorage.removeItem(WARD_PENDING_CART_KEY);

            return;

        }


        // Make sure this is the same product.
        if (
            Number(pendingItem.productId) !== productId
        ) {
            return;
        }


        try {

            // Check whether the user has logged in.
            const isLoggedIn = await checkWardLogin();

            if (!isLoggedIn) {
                return;
            }


            const pendingQuantity = Number(
                pendingItem.quantity || 1
            );


            // Restore the selected quantity.
            setQuantity(pendingQuantity);


            addButton.disabled = true;

            addButton.textContent = "Adding...";


            const result = await addWardCartItem(
                currentProduct,
                pendingQuantity
            );


            if (result === false) {

                resetAddButton();

                return;

            }


            showAddedMessage();


        } catch (error) {

            console.error(
                "Automatic cart addition error:",
                error
            );

            sessionStorage.removeItem(WARD_PENDING_CART_KEY);

            alert(error.message || "Could not add product to cart.");

            resetAddButton();

        }

    }


    // ==========================================
    // LOAD PRODUCT DETAILS
    // ==========================================

    async function loadProduct() {

        if (
            !Number.isInteger(productId) ||
            productId < 1
        ) {

            showMessage("Product not found");

            return;

        }


        try {

            const response = await fetch(
                `${API_URL}?action=flowerDetails&id=${productId}`,
                {

                    method: "GET",

                    credentials: "include",

                    headers: {
                        Accept: "application/json"
                    }

                }
            );


            const result = await response.json();


            if (
                !response.ok ||
                !result.success ||
                !result.data?.flower
            ) {

                throw new Error(
                    result.message || "Product could not be found."
                );

            }


            currentProduct = result.data.flower;

            currentProduct.stock = Number(
                currentProduct.stock ?? 0
            );

            currentProduct.price = Number(
                currentProduct.price ?? 0
            );


            // ==========================================
            // DISPLAY PRODUCT INFORMATION
            // ==========================================

            nameElement.textContent = currentProduct.name;


            descriptionElement.textContent =
                currentProduct.description ||
                "A thoughtful Ward selection, prepared with care.";


            categoryElement.textContent =
                currentProduct.category || "WARD COLLECTION";


            eyebrowElement.textContent =
                `THE ${String(
                    currentProduct.category || "WARD"
                ).toUpperCase()} COLLECTION`;


            priceElement.textContent =
                formatWardPrice(currentProduct.price);


            // ==========================================
            // PRODUCT IMAGE
            // ==========================================

            imageElement.src = resolveWardImage(
                currentProduct.image
            );

            imageElement.alt = currentProduct.name;

            imageElement.hidden = !currentProduct.image;


            imageElement.onerror = function () {

                imageElement.hidden = true;

            };


            document.title = `${currentProduct.name} | Ward`;


            // ==========================================
            // PRODUCT STOCK
            // ==========================================

            const stock = currentProduct.stock;


            if (stock > 0) {

                stockElement.textContent =
                    `${stock} available`;

                stockElement.classList.remove(
                    "out-of-stock"
                );

                addButton.disabled = false;

                addButton.textContent = "♡ Add to Cart";

            } else {

                stockElement.textContent = "Out of stock";

                stockElement.classList.add(
                    "out-of-stock"
                );

                addButton.disabled = true;

                addButton.textContent = "Out of Stock";

            }


            // Reset quantity
            setQuantity(1);


            // Automatically add the product if the user
            // returned from Login or Register.
            if (stock > 0) {

                await addPendingProductAfterLogin();

            }


        } catch (error) {

            console.error(
                "Product details error:",
                error
            );

            showMessage(
                error.message || "Could not load product"
            );

        }

    }


    // ==========================================
    // MINUS BUTTON
    // ==========================================

    minusButton.addEventListener("click", () => {

        setQuantity(quantity - 1);

    });


    // ==========================================
    // PLUS BUTTON
    // ==========================================

    plusButton.addEventListener("click", () => {

        setQuantity(quantity + 1);

    });


    // ==========================================
    // ADD TO CART
    // ==========================================

    addButton.addEventListener(
        "click",
        async () => {

            if (!currentProduct || isAddingToCart) {
                return;
            }


            if (currentProduct.stock < 1) {

                alert("This product is currently out of stock.");

                return;

            }


            try {

                isAddingToCart = true;

                addButton.disabled = true;

                addButton.textContent = "Adding...";


                const result = await addWardCartItem(
                    currentProduct,
                    quantity
                );


                // User is not logged in.
                // The popup is now displayed.
                if (result === false) {

                    resetAddButton();

                    return;

                }


                // Successfully added.
                showAddedMessage();


            } catch (error) {

                alert(error.message);

                resetAddButton();

            } finally {

                isAddingToCart = false;

            }

        }
    );


    // ==========================================
    // INITIALIZE PAGE
    // ==========================================

    loadProduct();

})();