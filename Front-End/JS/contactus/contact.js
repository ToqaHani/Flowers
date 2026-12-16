const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const contactForm = document.querySelector(".contact-form");
const sendButton = contactForm?.querySelector('button[type="submit"]');

const popup = document.getElementById("notificationPopup");
const popupIcon = document.getElementById("popupIcon");
const popupTitle = document.getElementById("popupTitle");
const popupText = document.getElementById("popupText");
const popupButton = document.getElementById("popupButton");


// ==========================================
// SHOW POPUP
// ==========================================

function showPopup(type, title, message) {

    popupIcon.className = `popup-icon ${type}`;

    popupIcon.textContent = type === "success" ? "✓" : "!";

    popupTitle.textContent = title;

    popupText.textContent = message;

    popup.classList.add("show");

}


// ==========================================
// CLOSE POPUP
// ==========================================

function closePopup() {

    popup.classList.remove("show");

}

popupButton.addEventListener("click", closePopup);


// Close when clicking outside the popup
popup.addEventListener("click", function (event) {

    if (event.target === popup) {
        closePopup();
    }

});


// ==========================================
// SUBMIT CONTACT FORM
// ==========================================

if (contactForm) {

    contactForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const name = document.querySelector("#name").value.trim();
        const email = document.querySelector("#email").value.trim();
        const subject = document.querySelector("#subject").value.trim();
        const message = document.querySelector("#message").value.trim();

        if (!name || !email || !subject || !message) {

            showPopup(
                "error",
                "Missing Information",
                "Please fill in all fields before sending your message."
            );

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

            if (response.ok && result.success) {

                contactForm.reset();

                showPopup(
                    "success",
                    "Message Sent!",
                    result.message || "Your message has been sent successfully. Thank you for contacting Ward!"
                );

            } else {

                showPopup(
                    "error",
                    "Something Went Wrong",
                    result.message || "Unable to send your message. Please try again."
                );

            }

        } catch (error) {

            console.error("Contact form error:", error);

            showPopup(
                "error",
                "Connection Error",
                "Unable to send your message. Please check your connection and try again."
            );

        } finally {

            sendButton.disabled = false;

            sendButton.innerHTML = 'Send Message <span>→</span>';

        }

    });

}