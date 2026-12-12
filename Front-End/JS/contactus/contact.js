const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const contactForm = document.querySelector(".contact-form");
const messageBox = document.querySelector("#form-message");
const sendButton = contactForm?.querySelector('button[type="submit"]');

if (contactForm && messageBox) {

    contactForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const name = document.querySelector("#name").value.trim();
        const email = document.querySelector("#email").value.trim();
        const subject = document.querySelector("#subject").value.trim();
        const message = document.querySelector("#message").value.trim();

        messageBox.textContent = "";

        if (!name || !email || !subject || !message) {
            messageBox.textContent = "Please fill in all fields.";
            messageBox.className = "error-message";
            return;
        }

        const formData = new FormData(contactForm);

        try {

            sendButton.disabled = true;
            sendButton.textContent = "Sending...";

            const response = await fetch(`${API_URL}?action=sendMessage`, {
                method: "POST",
                body: formData,
                headers: {
                    Accept: "application/json"
                }
            });

            const result = await response.json();

            messageBox.textContent =
                result.message || "Something went wrong. Please try again.";

            if (response.ok && result.success) {

                messageBox.className = "success-message";
                contactForm.reset();

            } else {

                messageBox.className = "error-message";

            }

        } catch (error) {

            console.error("Contact form error:", error);

            messageBox.textContent =
                "Unable to send your message. Please try again.";

            messageBox.className = "error-message";

        } finally {

            sendButton.disabled = false;
            sendButton.textContent = "Send Message";

        }

    });

}