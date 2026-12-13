const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

let loginTab = document.getElementById("login-tab");
let signupTab = document.getElementById("signup-tab");

let loginForm = document.getElementById("login-form");
let signupForm = document.getElementById("signup-form");


// ==========================================
// Switch between Login and Sign Up
// ==========================================

if (loginTab && signupTab && loginForm && signupForm) {

    function showLogin() {

        loginForm.style.display = "block";
        signupForm.style.display = "none";

        loginTab.classList.add("active");
        signupTab.classList.remove("active");

    }


    function showSignup() {

        signupForm.style.display = "block";
        loginForm.style.display = "none";

        signupTab.classList.add("active");
        loginTab.classList.remove("active");

    }


    loginTab.addEventListener("click", showLogin);

    signupTab.addEventListener("click", showSignup);


    // Open the correct tab according to the URL

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get("tab") === "register") {

        showSignup();

    } else {

        showLogin();

    }

}


// ==========================================
// Show / Hide Password
// ==========================================

const toggleButtons = document.querySelectorAll(".toggle-password");

toggleButtons.forEach(button => {

    button.addEventListener("click", function () {

        const targetId = button.dataset.target;

        const passwordInput = document.getElementById(targetId);

        const icon = button.querySelector("i");

        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");

            button.setAttribute("aria-label", "Hide password");

        } else {

            passwordInput.type = "password";

            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");

            button.setAttribute("aria-label", "Show password");

        }

    });

});


// ==========================================
// Field Error Messages
// ==========================================

function showFieldError(inputId, message) {

    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(`${inputId}-error`);

    if (!input || !errorElement) return;

    errorElement.textContent = message;
    errorElement.style.color = "#dc3545";

    input.classList.add("invalid");

}


function clearFieldError(inputId) {

    const input = document.getElementById(inputId);
    const errorElement = document.getElementById(`${inputId}-error`);

    if (!input || !errorElement) return;

    errorElement.textContent = "";
    errorElement.style.color = "";

    input.classList.remove("invalid");

}


function clearFormErrors(form) {

    form.querySelectorAll(".field-error").forEach(error => {

        error.textContent = "";

    });

    form.querySelectorAll(".form-control").forEach(input => {

        input.classList.remove("invalid");

    });

    const message = form.querySelector(".auth-message");

    if (message) {

        message.remove();

    }

}


// ==========================================
// General Auth Messages
// ==========================================

function showMessage(form, message, isSuccess) {

    let messageElement = form.querySelector(".auth-message");

    if (!messageElement) {

        messageElement = document.createElement("p");

        messageElement.className = "auth-message";

        form.appendChild(messageElement);

    }

    messageElement.textContent = message;

    messageElement.style.color = isSuccess ? "green" : "red";

}


// ==========================================
// Clear Error When Typing
// ==========================================

const authInputs = document.querySelectorAll(
    "#login-form .form-control, #signup-form .form-control"
);

authInputs.forEach(input => {

    input.addEventListener("input", function () {

        clearFieldError(input.id);

    });

});


// ==========================================
// Validate Strong Password
// ==========================================

function isStrongPassword(password) {

    const passwordRegex =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;

    return passwordRegex.test(password);

}


// ==========================================
// Register
// ==========================================

if (signupForm) {

    signupForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        clearFormErrors(signupForm);

        const fullName = document.getElementById("signup-name").value.trim();

        const email = document.getElementById("signup-email").value.trim();

        const password = document.getElementById("signup-password").value;

        const confirmPassword = document.getElementById("confirm-password").value;


        // Check Password Strength

        if (!isStrongPassword(password)) {

            showFieldError(
                "signup-password",
                "Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character."
            );

            document.getElementById("signup-password").focus();

            return;

        }


        // Check Password Confirmation

        if (password !== confirmPassword) {

            showFieldError(
                "confirm-password",
                "Passwords do not match."
            );

            document.getElementById("confirm-password").focus();

            return;

        }


        try {

            const response = await fetch(
                `${API_URL}?action=register`,
                {
                    method: "POST",

                    credentials: "include",

                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },

                    body: JSON.stringify({

                        full_name: fullName,

                        email: email,

                        password: password

                    })
                }
            );


            const result = await response.json();


            if (!response.ok) {

                throw new Error(
                    result.error || "Registration failed."
                );

            }


            showMessage(
                signupForm,
                "Account created successfully! Redirecting...",
                true
            );


            setTimeout(() => {

                window.location.href = "home.html";

            }, 1200);


        }

        catch (error) {

            showMessage(
                signupForm,
                error.message,
                false
            );

            console.error("Register Error:", error);

        }

    });

}


// ==========================================
// Login
// ==========================================

if (loginForm) {

    loginForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        clearFormErrors(loginForm);

        const email = document.getElementById("login-email").value.trim();

        const password = document.getElementById("login-password").value;


        try {

            const response = await fetch(
                `${API_URL}?action=login`,
                {
                    method: "POST",

                    credentials: "include",

                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },

                    body: JSON.stringify({

                        email: email,

                        password: password

                    })
                }
            );


            const result = await response.json();


            if (!response.ok) {

                throw new Error(
                    result.error || "Login failed."
                );

            }


            if (!result.user || !result.user.role) {

                throw new Error("User information was not returned.");

            }


            showMessage(
                loginForm,
                "Login successful! Redirecting...",
                true
            );


            // Redirect according to user role

            setTimeout(() => {

                if (result.user.role === "admin") {

                    window.location.href =
                        "http://127.0.0.1:8000/Front-End/Pages/admindashboard.php";

                }

                else {

                    window.location.href = "home.html";

                }

            }, 1000);

        }

        catch (error) {

            showFieldError(
                "login-password",
                error.message
            );

            document.getElementById("login-password").focus();

            console.error("Login Error:", error);

        }

    });

}


// ==========================================
// Profile
// ==========================================

let profileForm = document.getElementById("profileForm");

if (profileForm) {

    profileForm.addEventListener("submit", function (event) {

        event.preventDefault();

        let fullName = document.getElementById("fullName").value;

        let email = document.getElementById("email").value;


        document.getElementById("sidebarName").textContent = fullName;

        document.getElementById("sidebarEmail").textContent = email;


        profileForm.reset();


        document.getElementById("message").textContent =
            "Profile updated successfully!";

    });

}


// ==========================================
// Profile Picture
// ==========================================

let profilePicture = document.getElementById("profilePicture");

if (profilePicture) {

    profilePicture.addEventListener("change", function () {

        let file = profilePicture.files[0];

        if (file) {

            let imageURL = URL.createObjectURL(file);

            document.getElementById("sidebarImage").src = imageURL;

        }

    });

}