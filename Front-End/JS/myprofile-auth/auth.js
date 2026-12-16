const API_URL = "http://127.0.0.1:8000/Back-End/server.php";


// ==========================================
// RETURN TO PREVIOUS PAGE
// ==========================================

const AUTH_RETURN_KEY = "wardReturnUrl";


// Validate return URL
function isValidReturnUrl(value) {

    try {

        const url = new URL(
            value,
            window.location.origin
        );

        return (

            url.origin === window.location.origin &&

            url.pathname.startsWith("/Front-End/Pages/") &&

            !url.pathname.endsWith("/auth.html") &&

            !url.pathname.endsWith("/auth.php")

        );

    } catch {

        return false;

    }

}


// Get return destination
function getAuthReturnUrl(role) {

    const returnUrl = sessionStorage.getItem(
        AUTH_RETURN_KEY
    );

    // Remove saved URL after reading it
    sessionStorage.removeItem(AUTH_RETURN_KEY);


    // Return to previous page
    if (
        returnUrl &&
        isValidReturnUrl(returnUrl)
    ) {

        return returnUrl;

    }


    // Default destination
    if (role === "admin") {

        return "http://127.0.0.1:8000/Front-End/Pages/admindashboard.php";

    }

    return "home.php";

}



// ==========================================
// SWITCH BETWEEN LOGIN AND SIGN UP
// ==========================================

let loginTab = document.getElementById("login-tab");

let signupTab = document.getElementById("signup-tab");

let loginForm = document.getElementById("login-form");

let signupForm = document.getElementById("signup-form");


if (
    loginTab &&
    signupTab &&
    loginForm &&
    signupForm
) {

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


    const urlParams = new URLSearchParams(
        window.location.search
    );


    if (urlParams.get("tab") === "register") {

        showSignup();

    } else {

        showLogin();

    }

}



// ==========================================
// SHOW / HIDE PASSWORD
// ==========================================

const toggleButtons = document.querySelectorAll(
    ".toggle-password"
);


toggleButtons.forEach(button => {

    button.addEventListener("click", function () {

        const targetId = button.dataset.target;

        const passwordInput = document.getElementById(
            targetId
        );

        const icon = button.querySelector("i");


        if (!passwordInput || !icon) {
            return;
        }


        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            icon.classList.remove("fa-eye");

            icon.classList.add("fa-eye-slash");

            button.setAttribute(
                "aria-label",
                "Hide password"
            );

        } else {

            passwordInput.type = "password";

            icon.classList.remove("fa-eye-slash");

            icon.classList.add("fa-eye");

            button.setAttribute(
                "aria-label",
                "Show password"
            );

        }

    });

});



// ==========================================
// FIELD ERROR MESSAGES
// ==========================================

function showFieldError(inputId, message) {

    const input = document.getElementById(inputId);

    const errorElement = document.getElementById(
        `${inputId}-error`
    );


    if (!input || !errorElement) {
        return;
    }


    errorElement.textContent = message;

    errorElement.style.color = "#dc3545";

    input.classList.add("invalid");

}



function clearFieldError(inputId) {

    const input = document.getElementById(inputId);

    const errorElement = document.getElementById(
        `${inputId}-error`
    );


    if (!input || !errorElement) {
        return;
    }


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
// GENERAL AUTH MESSAGES
// ==========================================

function showMessage(form, message, isSuccess) {

    let messageElement = form.querySelector(
        ".auth-message"
    );


    if (!messageElement) {

        messageElement = document.createElement("p");

        messageElement.className = "auth-message";

        form.appendChild(messageElement);

    }


    messageElement.textContent = message;

    messageElement.style.color = isSuccess
        ? "green"
        : "red";

}



// ==========================================
// CLEAR ERROR WHEN TYPING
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
// VALIDATE STRONG PASSWORD
// ==========================================

function isStrongPassword(password) {

    const passwordRegex =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;

    return passwordRegex.test(password);

}



// ==========================================
// REGISTER
// ==========================================

if (signupForm) {

    signupForm.addEventListener(
        "submit",
        async function (event) {

            event.preventDefault();

            clearFormErrors(signupForm);


            const fullName = document
                .getElementById("signup-name")
                .value.trim();

            const email = document
                .getElementById("signup-email")
                .value.trim();

            const password = document
                .getElementById("signup-password")
                .value;

            const confirmPassword = document
                .getElementById("confirm-password")
                .value;



            // Validate password
            if (!isStrongPassword(password)) {

                showFieldError(
                    "signup-password",
                    "Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character."
                );

                document
                    .getElementById("signup-password")
                    .focus();

                return;

            }



            // Confirm password
            if (password !== confirmPassword) {

                showFieldError(
                    "confirm-password",
                    "Passwords do not match."
                );

                document
                    .getElementById("confirm-password")
                    .focus();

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



                // Return to previous page
                setTimeout(() => {

                    window.location.href = getAuthReturnUrl(
                        result.role || "customer"
                    );

                }, 1000);



            } catch (error) {

                showMessage(
                    signupForm,
                    error.message,
                    false
                );

                console.error(
                    "Register Error:",
                    error
                );

            }

        }
    );

}



// ==========================================
// LOGIN
// ==========================================

if (loginForm) {

    loginForm.addEventListener(
        "submit",
        async function (event) {

            event.preventDefault();

            clearFormErrors(loginForm);


            const email = document
                .getElementById("login-email")
                .value.trim();

            const password = document
                .getElementById("login-password")
                .value;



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



                if (
                    !result.user ||
                    !result.user.role
                ) {

                    throw new Error(
                        "User information was not returned."
                    );

                }



                showMessage(
                    loginForm,
                    "Login successful! Redirecting...",
                    true
                );



                // Return to previous page
                setTimeout(() => {

                    window.location.href = getAuthReturnUrl(
                        result.user.role
                    );

                }, 1000);



            } catch (error) {

                showFieldError(
                    "login-password",
                    error.message
                );

                document
                    .getElementById("login-password")
                    .focus();


                console.error(
                    "Login Error:",
                    error
                );

            }

        }
    );

}



// ==========================================
// PROFILE
// ==========================================

let profileForm = document.getElementById("profileForm");


if (profileForm) {

    profileForm.addEventListener(
        "submit",
        function (event) {

            event.preventDefault();


            let fullName = document
                .getElementById("fullName")
                .value;

            let email = document
                .getElementById("email")
                .value;


            document.getElementById(
                "sidebarName"
            ).textContent = fullName;


            document.getElementById(
                "sidebarEmail"
            ).textContent = email;


            profileForm.reset();


            document.getElementById(
                "message"
            ).textContent = "Profile updated successfully!";

        }
    );

}



// ==========================================
// PROFILE PICTURE
// ==========================================

let profilePicture = document.getElementById(
    "profilePicture"
);


if (profilePicture) {

    profilePicture.addEventListener(
        "change",
        function () {

            let file = profilePicture.files[0];


            if (file) {

                let imageURL = URL.createObjectURL(file);


                document.getElementById(
                    "sidebarImage"
                ).src = imageURL;

            }

        }
    );

}