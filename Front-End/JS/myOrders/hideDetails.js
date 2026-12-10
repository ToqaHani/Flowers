function hideDetails(order) {
    document.getElementById(`details-${order.id}`).remove();
}

export default hideDetails;