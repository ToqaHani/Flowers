function paymentMethod(type) {

    document.getElementById("creditDetails").innerHTML = "";
    document.getElementById("cashDetails").innerHTML = "";
    document.getElementById("instaDetails").innerHTML = "";

    if (type == "credit") {
        document.getElementById("creditDetails").innerHTML =
            `<h4>Credit Card Number:</h4><p>1111-2222-3333-4444</p><button class="copy" type="button" onclick="copyText(this,'1111-2222-3333-4444')">Copy</button>`;
    }
    else if (type == "insta") {
        document.getElementById("instaDetails").innerHTML =
            `<h4>Insta Number:</h4><p>01234567890</p><button class="copy" type="button" onclick="copyText(this,'01234567890')">Copy</button>`;
    }
}

window.paymentMethod = paymentMethod;
export default paymentMethod;