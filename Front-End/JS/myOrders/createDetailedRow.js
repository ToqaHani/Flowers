function createDetailedRow(order) {
    return `
        <tr id="details-${order.id}">
            <td colspan="5">
                <div class="items-info">
                    <h3>Ordered Items</h3>

                    <div class="items-container">
                        ${order.items.map(item => `
                            <div class="item-card">
                                <img src="${item.image}" alt="${item.name}">
                                <div class="item-data">
                                    <h4>${item.name}</h4>
                                    <p>Quantity: ${item.quantity}</p>
                                    <p>Price: $${item.price}</p>
                                    <p>Total price: $${item.quantity * item.price}</p>
                                </div>
                            </div>
                        `).join("")}
                    </div>
                </div>

            </div>
        </td>
    </tr>
`;
}
window.createDetailedRow = createDetailedRow
export default createDetailedRow;