
let contactForm = document.querySelector(".contact-form");

contactForm.addEventListener("submit", function(event) {

    event.preventDefault();

    let name = document.querySelector("#name").value.trim();
    let email = document.querySelector("#email").value.trim();
    let subject = document.querySelector("#subject").value.trim();
    let message = document.querySelector("#message").value.trim();

    if (name === "" || email === "" || subject === "" || message === "") {
        alert("Please fill in all fields");
    }
    else {
        alert("Your message has been sent successfully!");
        contactForm.reset();
    }

});
