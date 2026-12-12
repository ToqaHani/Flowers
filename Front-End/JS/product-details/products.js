(() => {

    const API_URL = WARD_API_BASE_URL;

    const params = new URLSearchParams(
        window.location.search
    );

    const productId = Number(params.get("id"));


    const nameElement = document.getElementById("product-name");

    const descriptionElement =
        document.getElementById("product-description");

    const categoryElement =
        document.getElementById("product-family");

    const eyebrowElement =
        document.getElementById("product-category");

    const priceElement =
        document.getElementById("product-price");

    const imageElement =
        document.getElementById("product-image");

    const quantityElement =
        document.getElementById("quantity");

    const addButton =
        document.querySelector(".add-cart-btn");

    const stockElement =
        document.getElementById("product-stock");

    const minusButton =
        document.getElementById("minus");

    const plusButton =
        document.getElementById("plus");


    let currentProduct = null;

    let quantity = 1;


    // Show error message
    function showMessage(message) {

        nameElement.textContent = message;

        descriptionElement.textContent =
            "Please return to the shop and choose another product.";

        addButton.disabled = true;

    }


    // Update quantity
    function setQuantity(value) {

        const maximum = Number(
            currentProduct?.stock || 1
        );

        quantity = Math.min(
            maximum,
            Math.max(1, Number(value) || 1)
        );

        quantityElement.textContent = String(quantity);

        minusButton.disabled = quantity <= 1;

        plusButton.disabled = quantity >= maximum;

    }


    // Load product details
    async function loadProduct() {

        if (!Number.isInteger(productId) || productId < 1) {

            showMessage("Product not found");

            return;

        }


        try {

            const response = await fetch(
                `${API_URL}?action=flowerDetails&id=${productId}`,
                {
                    method: "GET",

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


            // Display product information
            nameElement.textContent =
                currentProduct.name;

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


            // Display image
            imageElement.src =
                resolveWardImage(currentProduct.image);

            imageElement.alt =
                currentProduct.name;

            imageElement.hidden =
                !currentProduct.image;


            imageElement.onerror = function () {

                imageElement.hidden = true;

            };


            document.title =
                `${currentProduct.name} | Ward`;


            // Display stock
            const stock = Number(
                currentProduct.stock || 0
            );

            stockElement.textContent =
                stock > 0
                    ? `${stock} available`
                    : "Out of stock";

            stockElement.classList.toggle(
                "out-of-stock",
                stock < 1
            );


            addButton.disabled = stock < 1;

            addButton.textContent =
                stock < 1
                    ? "Out of Stock"
                    : "♡ Add to Cart";


            setQuantity(1);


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


    // Decrease quantity
    minusButton.addEventListener("click", () => {

        setQuantity(quantity - 1);

    });


    // Increase quantity
    plusButton.addEventListener("click", () => {

        setQuantity(quantity + 1);

    });


    // Add product to cart
    addButton.addEventListener("click", async () => {

        if (!currentProduct) {
            return;
        }

        try {

            addButton.disabled = true;

            const result = await addWardCartItem(
                currentProduct,
                quantity
            );


            // User was redirected to login
            if (result === false) {
                return;
            }


            addButton.textContent =
                "✓ Added to Cart";


            window.setTimeout(() => {

                if (currentProduct && currentProduct.stock > 0) {

                    addButton.textContent =
                        "♡ Add to Cart";

                    addButton.disabled = false;

                }

            }, 1200);


        } catch (error) {

            alert(error.message);

            addButton.disabled = false;

        }

    });


    // Load product when page opens
    loadProduct();

})();