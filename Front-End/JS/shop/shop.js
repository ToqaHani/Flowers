const API_URL = "http://127.0.0.1:8000/Back-End/server.php";


// ================= SHOP SECTIONS =================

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


// ================= ESCAPE HTML =================

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);

}


// ================= IMAGE PATH =================

function getImagePath(image) {

    if (!image) {
        return "";
    }

    image = String(image).trim();

    if (/^https?:\/\//i.test(image)) {
        return image;
    }

    if (image.startsWith("/uploads/flowers/")) {
        return `http://127.0.0.1:8000/Back-End/public${image}`;
    }

    if (image.startsWith("/")) {
        return `http://127.0.0.1:8000${image}`;
    }

    return image;

}


// ================= PRODUCT DETAILS =================

function openProduct(id) {

    if (!id || Number(id) <= 0) {
        return;
    }

    window.location.href =
        `product-details.html?id=${encodeURIComponent(id)}`;

}


// ================= FLOWER CARD =================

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


// ================= BOUQUET / CARD =================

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


// ================= DISPLAY PRODUCTS =================

function displayProducts(products) {

    Object.values(SHOP_SECTIONS).forEach(sectionInfo => {

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (container) {
            container.innerHTML = "";
        }

        if (section) {
            section.style.display = "";
        }

    });


    products.forEach(product => {

        const category = String(product.category || "")
            .trim()
            .toLowerCase();

        const categoryKey = Object.keys(SHOP_SECTIONS).find(key =>
            key.trim().toLowerCase() === category
        );

        if (!categoryKey) {

            console.warn("Unknown product category:", product.category);

            return;

        }

        const sectionInfo = SHOP_SECTIONS[categoryKey];

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (!container) {

            console.warn("Container not found:", sectionInfo.id);

            return;

        }

        const card = sectionInfo.type === "flower"
            ? createFlowerCard(product)
            : createBouquetCard(product);

        container.insertAdjacentHTML("beforeend", card);

    });


    Object.values(SHOP_SECTIONS).forEach(sectionInfo => {

        const section = document.getElementById(sectionInfo.id);

        const container = section?.querySelector(sectionInfo.container);

        if (container && container.children.length === 0) {

            container.innerHTML = `
                <p class="empty-message">
                    No products available in this collection yet ♡
                </p>
            `;

        }

    });

}


// ================= LOAD PRODUCTS =================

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


// ================= SEARCH ELEMENTS =================

const searchInput = document.getElementById("search-input");

const searchForm = document.getElementById("search-form");

const suggestions = document.getElementById("search-suggestions");


// ================= GET PRODUCT CARDS =================

function getProductCards() {

    return document.querySelectorAll(
        ".flower-card, .bouquet-card"
    );

}


// ================= SEARCH PRODUCTS =================

function searchProducts(value) {

    const searchValue = value.toLowerCase();

    getProductCards().forEach(card => {

        const matches = card.textContent
            .toLowerCase()
            .includes(searchValue);

        card.style.display = matches ? "" : "none";

    });


    document.querySelectorAll(".collection").forEach(section => {

        section.style.display = "";

    });

}


// ================= SEARCH SUGGESTIONS =================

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


    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        searchProducts(searchInput.value.trim());

        suggestions.style.display = "none";

    });


    document.addEventListener("click", function (event) {

        if (!searchForm.contains(event.target)) {

            suggestions.style.display = "none";

        }

    });

}


// ================= CATEGORY NAVIGATION =================

function scrollToCollection() {

    const hash = window.location.hash;

    if (!hash) return;

    const target = document.querySelector(hash);

    if (!target) return;

    requestAnimationFrame(() => {

        setTimeout(() => {

            target.scrollIntoView({

                behavior: "smooth",

                block: "start"

            });

        }, 100);

    });

}


// ================= INITIALIZE SHOP =================

async function initializeShop() {

    await loadProducts();

    scrollToCollection();

}


// ================= LOAD WHEN PAGE OPENS =================

initializeShop();


// ================= HANDLE CATEGORY CHANGES =================

window.addEventListener("hashchange", scrollToCollection);