const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

// Profile elements
const profileForm = document.getElementById("profileForm");
const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const addressInput = document.getElementById("address");

const sidebarName = document.getElementById("sidebarName");
const sidebarEmail = document.getElementById("sidebarEmail");

const message = document.getElementById("message");

// Display messages
function showProfileMessage(text, isSuccess) {
    message.textContent = text;

    message.style.color = isSuccess ? "green" : "red";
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

// Load current user's profile
async function loadProfile() {
    try {
        const response = await fetch(`${API_URL}?action=myProfile`, {
            method: "GET",
            credentials: "include"
        });

        const result = await response.json();

        if (response.status === 401) {
            window.location.href = "auth.html";
            return;
        }

        if (!response.ok || !result.success) {
            throw new Error(result.error || "Failed to load profile");
        }

        const user = result.user;

        // Fill form fields
        fullNameInput.value = user.full_name || "";
        emailInput.value = user.email || "";
        phoneInput.value = user.phone || "";
        addressInput.value = user.address || "";

        // Update sidebar
        updateSidebar(user);

    } catch (error) {
        console.error("Profile Error:", error);

        showProfileMessage(
            error.message || "Something went wrong while loading your profile.",
            false
        );
    }
}


// Save profile changes
profileForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const profileData = {
        full_name: fullNameInput.value.trim(),
        email: emailInput.value.trim(),
        phone: phoneInput.value.trim(),
        address: addressInput.value.trim()
    };

    if (
        !profileData.full_name ||
        !profileData.email ||
        !profileData.phone ||
        !profileData.address
    ) {
        showProfileMessage("Please fill in all fields.", false);
        return;
    }

    try {
        const response = await fetch(`${API_URL}?action=updateProfile`, {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(profileData)
        });

        const result = await response.json();

        if (response.status === 401) {
            window.location.href = "auth.html";
            return;
        }

        if (!response.ok || !result.success) {
            throw new Error(result.error || "Failed to update profile");
        }

        // Update sidebar with saved information
        updateSidebar(result.user);

        showProfileMessage("Profile updated successfully!", true);

    } catch (error) {
        console.error("Update Profile Error:", error);

        showProfileMessage(
            error.message || "Something went wrong while updating your profile.",
            false
        );
    }
});


// Logout
async function logout() {
    try {
        const response = await fetch(`${API_URL}?action=logout`, {
            method: "POST",
            credentials: "include"
        });

        const result = await response.json();

        if (response.ok && result.success) {
            window.location.href = "auth.html";
        } else {
            alert("Failed to logout. Please try again.");
        }

    } catch (error) {
        console.error("Logout Error:", error);
        alert("Something went wrong while logging out.");
    }
}


// Load profile when page opens
document.addEventListener("DOMContentLoaded", loadProfile);