const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const SHOP_SECTIONS = {
    "Flowers": {
        id: "flower-collection",
        container: ".flower-grid",
        type: "flower"
    },

    "Bouquets": {
        id: "bouquet-collection",
        container: ".bouquet",
        type: "bouquet"
    },

    "Birthday": {
        id: "birthday-collection",
        container: ".bouquet",
        type: "bouquet"
    },

    "Love": {
        id: "love-collection",
        container: ".bouquet",
        type: "bouquet"
    },

    "Graduation": {
        id: "graduation-collection",
        container: ".bouquet",
        type: "bouquet"
    },

    "Just Because": {
        id: "just-because-collection",
        container: ".bouquet",
        type: "bouquet"
    },

    "Cards": {
        id: "cards-collection",
        container: ".bouquet",
        type: "bouquet"
    }
};


// Prevent HTML injection
function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);

}


// Build product image path
function getImagePath(image) {

    if (!image) {
        return "";
    }

    image = String(image).trim();

    // External image URL
    if (/^https?:\/\//i.test(image)) {
        return image;
    }

    // Uploaded images from admin dashboard
    if (image.startsWith("/uploads/flowers/")) {
        return `http://127.0.0.1:8000/Back-End/public${image}`;
    }

    // Other absolute paths
    if (image.startsWith("/")) {
        return `http://127.0.0.1:8000${image}`;
    }

    // Relative paths
    return image;

}


// Open product details page
function openProduct(id) {

    if (!id || Number(id) <= 0) {
        return;
    }

    window.location.href =
        `product-details.html?id=${encodeURIComponent(id)}`;

}


// Create a flower card
function createFlowerCard(product) {

    const id = Number(product.flower_id);
    const name = escapeHTML(product.name);
    const category = escapeHTML(product.category);
    const description = escapeHTML(product.description);
    const image = escapeHTML(getImagePath(product.image));
    const price = Number(product.price).toLocaleString("en-US");

    return `
        <article class="flower-card"
                 data-product-id="${id}"
                 role="link"
                 tabindex="0"
                 onclick="openProduct(${id})"
                 onkeydown="if(event.key === 'Enter'){openProduct(${id});}">

            <div class="flower-image">

                <img src="${image}"
                     alt="${name}"
                     loading="lazy"
                     onerror="this.style.display='none'">

            </div>

            <div class="flower-info">

                <p class="flower-family">${category.toUpperCase()}</p>

                <h3>${name}</h3>

                <p class="description">${description}</p>

                <div class="flower-bottom">

                    <strong>${price} EGP</strong>

                </div>

            </div>

        </article>
    `;

}


// Create a bouquet / card product card
function createBouquetCard(product) {

    const id = Number(product.flower_id);
    const name = escapeHTML(product.name);
    const description = escapeHTML(product.description);
    const image = escapeHTML(getImagePath(product.image));
    const price = Number(product.price).toLocaleString("en-US");

    return `
        <article class="bouquet-card"
                 data-product-id="${id}"
                 role="link"
                 tabindex="0"
                 onclick="openProduct(${id})"
                 onkeydown="if(event.key === 'Enter'){openProduct(${id});}">

            <div class="bouquet-image">

                <img src="${image}"
                     alt="${name}"
                     loading="lazy"
                     onerror="this.style.display='none'">

            </div>

            <div class="bouquet-info">

                <h3>${name}</h3>

                <p class="description">${description}</p>

                <div class="bouquet-bottom">

                    <strong>${price} EGP</strong>

                </div>

            </div>

        </article>
    `;

}


// Display products in their correct sections
function displayProducts(products) {

    // Empty all product containers first
    Object.values(SHOP_SECTIONS).forEach(sectionInfo => {

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (container) {
            container.innerHTML = "";
        }

    });


    // Add each product to its category
    products.forEach(product => {

        const category = String(product.category || "").trim();

        const sectionInfo = SHOP_SECTIONS[category];

        // Ignore products with unknown categories
        if (!sectionInfo) {

            console.warn("Unknown product category:", category);

            return;
        }

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (!container) {
            return;
        }

        if (sectionInfo.type === "flower") {

            container.insertAdjacentHTML(
                "beforeend",
                createFlowerCard(product)
            );

        } else {

            container.insertAdjacentHTML(
                "beforeend",
                createBouquetCard(product)
            );

        }

    });


    // Hide empty categories
    Object.values(SHOP_SECTIONS).forEach(sectionInfo => {

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (section && container) {

            section.style.display =
                container.children.length > 0 ? "" : "none";

        }

    });

}


// Load products from database
async function loadProducts() {

    try {

        const response = await fetch(`${API_URL}?action=allFlowers`, {

            method: "GET",

            headers: {
                "Accept": "application/json"
            }

        });

        const result = await response.json();

        if (!response.ok || result.success !== true) {

            throw new Error(
                result.message || "Failed to load products"
            );

        }

        // Get flowers from the API response
        const products = result.data?.flowers || [];

        if (!Array.isArray(products)) {

            throw new Error("Invalid products response");

        }

        displayProducts(products);

        console.log("Products loaded successfully:", products);

    } catch (error) {

        console.error("Error loading products:", error);

    }

}


// Search products
const searchInput = document.getElementById("search-input");
const searchForm = document.getElementById("search-form");
const suggestions = document.getElementById("search-suggestions");


// Get all product cards
function getProductCards() {

    return document.querySelectorAll(
        ".flower-card, .bouquet-card"
    );

}


// Search products
function searchProducts(value) {

    const searchValue = value.toLowerCase();

    getProductCards().forEach(card => {

        const matches = card.textContent
            .toLowerCase()
            .includes(searchValue);

        card.style.display = matches ? "" : "none";

    });


    // Hide categories with no matching products
    document.querySelectorAll(".collection").forEach(section => {

        const visibleProducts = [
            ...section.querySelectorAll(".flower-card, .bouquet-card")
        ].some(card => card.style.display !== "none");

        section.style.display = visibleProducts ? "" : "none";

    });

}


// Search suggestions
if (searchInput && searchForm && suggestions) {

    searchInput.addEventListener("input", function () {

        const value = searchInput.value.trim().toLowerCase();

        suggestions.innerHTML = "";

        if (!value) {

            suggestions.style.display = "none";

            searchProducts("");

            return;
        }


        const results = [...getProductCards()].filter(card => {

            const heading = card.querySelector("h3");

            return heading &&
                heading.textContent.toLowerCase().includes(value);

        });


        suggestions.style.display = "block";


        if (results.length === 0) {

            suggestions.innerHTML =
                '<div class="no-results">No products found ♡</div>';

            return;
        }


        results.slice(0, 8).forEach(card => {

            const item = document.createElement("div");

            item.className = "suggestion-item";

            item.textContent =
                card.querySelector("h3").textContent.trim();

            item.addEventListener("click", function () {

                openProduct(card.dataset.productId);

            });

            suggestions.appendChild(item);

        });

    });


    // Search button
    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        searchProducts(searchInput.value.trim());

        suggestions.style.display = "none";

    });


    // Close suggestions when clicking outside
    document.addEventListener("click", function (event) {

        if (!searchForm.contains(event.target)) {

            suggestions.style.display = "none";

        }

    });

}


// Load products when page opens
loadProducts();