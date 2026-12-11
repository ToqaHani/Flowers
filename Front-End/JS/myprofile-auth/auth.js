let loginTab = document.getElementById("login-tab");
let signupTab = document.getElementById("signup-tab");
let loginForm = document.getElementById("login-form");
let signupForm = document.getElementById("signup-form");

// Switch between Login and Sign Up
if (loginTab && signupTab && loginForm && signupForm) {
    loginTab.addEventListener("click", function () {
        loginForm.style.display = "block";
        signupForm.style.display = "none";

        loginTab.classList.add("active");
        signupTab.classList.remove("active");
    });

    signupTab.addEventListener("click", function () {
        signupForm.style.display = "block";
        loginForm.style.display = "none";

        signupTab.classList.add("active");
        loginTab.classList.remove("active");
    });
}


// Display messages
function showMessage(form, message, isSuccess) {
    let messageElement = form.querySelector(".auth-message");

    if (!messageElement) {
        messageElement = document.createElement("p");
        messageElement.className = "auth-message";
        form.prepend(messageElement);
    }

    messageElement.textContent = message;
    messageElement.style.color = isSuccess ? "green" : "red";
}


// Register
if (signupForm) {
    signupForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const fullName = document.getElementById("signup-name").value.trim();
        const email = document.getElementById("signup-email").value.trim();
        const password = document.getElementById("signup-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;

        if (password !== confirmPassword) {
            showMessage(signupForm, "Passwords do not match.", false);
            return;
        }

        try {
            const response = await fetch(
                "http://127.0.0.1:8000/Back-End/server.php?action=register",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json"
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
                throw new Error(result.error || result.message || "Registration failed.");
            }

            showMessage(signupForm, result.message || "Registered successfully!", true);

            signupForm.reset();
        }
        catch (error) {
            showMessage(signupForm, error.message, false);
            console.error("Register Error:", error);
        }
    });
}


// Login
if (loginForm) {
    loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const email = document.getElementById("login-email").value.trim();
        const password = document.getElementById("login-password").value;

        try {
            const response = await fetch(
                "http://127.0.0.1:8000/Back-End/server.php?action=login",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || result.message || "Login failed.");
            }

            if (!result.user || !result.user.role) {
                throw new Error("User role was not returned by the server.");
            }

            showMessage(loginForm, "Login successful! Redirecting...", true);

            console.log("Logged in user:", result.user);

            // Redirect according to user role
            if (result.user.role === "admin") {
                window.location.href = "http://127.0.0.1:8000/Front-End/Pages/admindashboard.php";
            }
            else {
                window.location.href = "home.html";
            }

        }
        catch (error) {
            showMessage(loginForm, error.message, false);
            console.error("Login Error:", error);
        }
    });
}


// Profile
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


// Profile Picture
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