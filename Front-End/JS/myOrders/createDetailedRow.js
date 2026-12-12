function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);
}

function getImagePath(image) {
    if (!image) return "";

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

function createDetailedRow(orderId, items) {

    return `
        <tr id="details-${orderId}">
            <td colspan="5">
                <div class="items-info">
                    <h3>Ordered Items</h3>

                    <div class="items-container">

                        ${items.map(item => {

                            const quantity = Number(item.quantity) || 0;
                            const price = Number(item.unit_price) || 0;

                            return `
                                <div class="item-card">

                                    <img
                                        src="${escapeHTML(getImagePath(item.image))}"
                                        alt="${escapeHTML(item.name)}"
                                        onerror="this.style.display='none'"
                                    >

                                    <div class="item-data">
                                        <h4>${escapeHTML(item.name)}</h4>

                                        <p>Quantity: ${quantity}</p>

                                        <p>Price: ${price.toFixed(2)} EGP</p>

                                        <p>
                                            Total price:
                                            ${(quantity * price).toFixed(2)} EGP
                                        </p>
                                    </div>

                                </div>
                            `;
                        }).join("")}

                    </div>
                </div>
            </td>
        </tr>
    `;
}

export default createDetailedRow;