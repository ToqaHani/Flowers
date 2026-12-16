function paymentMethod(type) {

    const creditDetails = document.getElementById("creditDetails");
    const instaDetails = document.getElementById("instaDetails");

    creditDetails.innerHTML = "";
    instaDetails.innerHTML = "";

    // Reset copy status whenever payment method changes
    if (typeof window.resetPaymentCopyState === "function") {
        window.resetPaymentCopyState(type);
    }


    // ================= CREDIT CARD =================

    if (type === "credit") {

        const cardNumber = "1111-2222-3333-4444";

        creditDetails.innerHTML = `

            <h4>Credit Card Number:</h4>

            <p>${cardNumber}</p>

            <button
                class="copy"
                type="button"
                onclick="copyText(this, '${cardNumber}')">

                Copy

            </button>

        `;

    }


    // ================= INSTAPAY =================

    else if (type === "insta") {

        const instaNumber = "01234567890";

        instaDetails.innerHTML = `

            <h4>InstaPay Number:</h4>

            <p>${instaNumber}</p>

            <button
                class="copy"
                type="button"
                onclick="copyText(this, '${instaNumber}')">

                Copy

            </button>

        `;

    }

}


window.paymentMethod = paymentMethod;