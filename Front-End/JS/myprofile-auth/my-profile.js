const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const profileForm = document.getElementById("profileForm");

const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const addressInput = document.getElementById("address");

const sidebarName = document.getElementById("sidebarName");
const sidebarEmail = document.getElementById("sidebarEmail");

const message = document.getElementById("message");

const saveButton = profileForm?.querySelector(
    'button[type="submit"]'
);


// Display messages
function showProfileMessage(text, isSuccess = false) {
    if (!message) return;

    message.textContent = text;
    message.style.color = isSuccess ? "green" : "red";
}


// Redirect to login
function redirectToLogin() {
    window.location.href = "auth.html";
}


// Update sidebar information
function updateSidebar(user) {
    if (sidebarName) {
        sidebarName.textContent = user.full_name || "";
    }

    if (sidebarEmail) {
        sidebarEmail.textContent = user.email || "";
    }
}


// Load profile data
async function loadProfile() {
    try {
        const response = await fetch(
            `${API_URL}?action=myProfile`,
            {
                method: "GET",
                credentials: "include",
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const result = await response.json();

        if (response.status === 401) {
            redirectToLogin();
            return;
        }

        if (!response.ok || !result.success || !result.user) {
            throw new Error(
                result.error || "Failed to load profile."
            );
        }

        const user = result.user;

        fullNameInput.value = user.full_name || "";
        emailInput.value = user.email || "";
        phoneInput.value = user.phone || "";
        addressInput.value = user.address || "";

        updateSidebar(user);

    } catch (error) {
        console.error("Profile Error:", error);

        showProfileMessage(
            error.message || "Unable to load your profile.",
            false
        );
    }
}


// Update profile
if (profileForm) {

    profileForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const profileData = {
            full_name: fullNameInput.value.trim(),
            email: emailInput.value.trim(),
            phone: phoneInput.value.trim(),
            address: addressInput.value.trim()
        };

        showProfileMessage("");

        // Validate empty fields
        if (
            !profileData.full_name ||
            !profileData.email ||
            !profileData.phone ||
            !profileData.address
        ) {
            showProfileMessage(
                "Please fill in all fields.",
                false
            );
            return;
        }

        // Validate Egyptian phone number
        const phonePattern = /^01[0125][0-9]{8}$/;

        if (!phonePattern.test(profileData.phone)) {
            showProfileMessage(
                "Please enter a valid Egyptian phone number (11 digits).",
                false
            );
            return;
        }

        try {

            if (saveButton) {
                saveButton.disabled = true;
                saveButton.textContent = "Saving...";
            }

            const response = await fetch(
                `${API_URL}?action=updateProfile`,
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json"
                    },
                    body: JSON.stringify(profileData)
                }
            );

            const result = await response.json();

            if (response.status === 401) {
                redirectToLogin();
                return;
            }

            if (!response.ok || !result.success) {
                throw new Error(
                    result.error || "Failed to update profile."
                );
            }

            updateSidebar(result.user);

            showProfileMessage(
                result.message || "Profile updated successfully!",
                true
            );

        } catch (error) {

            console.error("Update Profile Error:", error);

            showProfileMessage(
                error.message || "Unable to update profile.",
                false
            );

        } finally {

            if (saveButton) {
                saveButton.disabled = false;
                saveButton.textContent = "Save Changes";
            }
        }
    });
}


// Logout
async function logout() {

    try {

        const response = await fetch(
            `${API_URL}?action=logout`,
            {
                method: "POST",
                credentials: "include",
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const result = await response.json();

        if (response.ok && result.success) {
            redirectToLogin();
        } else {
            alert(
                result.error || "Failed to logout. Please try again."
            );
        }

    } catch (error) {

        console.error("Logout Error:", error);

        alert("Something went wrong while logging out.");
    }
}


// Make logout available to inline HTML onclick
window.logout = logout;


// Load profile when page opens
document.addEventListener("DOMContentLoaded", loadProfile);