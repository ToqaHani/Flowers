function hideDetails(orderId) {

    const detailsRow = document.getElementById(`details-${orderId}`);

    if (detailsRow) {
        detailsRow.remove();
    }
}

export default hideDetails;