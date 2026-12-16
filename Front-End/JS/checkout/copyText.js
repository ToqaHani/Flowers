function copyText(btn, text) {

    navigator.clipboard.writeText(text)

        .then(() => {

            btn.innerText = "Copied!";

            btn.style.backgroundColor = "green";


            // Enable Place Order after successful copy
            if (typeof window.markPaymentCopied === "function") {

                window.markPaymentCopied();

            }


            setTimeout(() => {

                btn.innerText = "Copy";

                btn.style.backgroundColor = "";

            }, 2000);

        })

        .catch(() => {

            alert("Could not copy the number.");

        });

}


window.copyText = copyText;