
let contactForm = document.querySelector(".contact-form");

contactForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    let name = document.querySelector("#name").value.trim();
    let email = document.querySelector("#email").value.trim();
    let subject = document.querySelector("#subject").value.trim();
    let message = document.querySelector("#message").value.trim();

    let messageBox = document.querySelector("#form-message");

    if (name === "" || email === "" || subject === "" || message === "") {
        messageBox.textContent = "Please fill in all fields.";
        messageBox.className = "error-message";
    }
    else {
        let formData = new FormData(contactForm);

        try {
            let response = await fetch("../../Back-End/server.php?action=sendMessage", {
                method: "POST",
                body: formData
            });

            let responseText = await response.text();

console.log("Status:", response.status);
console.log("Response:", responseText);

let result = JSON.parse(responseText);
            messageBox.textContent = result.message;

            if (result.success) {
                messageBox.className = "success-message";
                contactForm.reset();
            }
            else {
                messageBox.className = "error-message";
            }

        }
        catch (error) {
            messageBox.textContent = "Something went wrong. Please try again.";
            messageBox.className = "error-message";
        }
    }

});
