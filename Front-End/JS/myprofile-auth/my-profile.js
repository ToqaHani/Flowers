const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

// ================= PROFILE ELEMENTS =================

const profileForm = document.getElementById("profileForm");

const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const cityInput = document.getElementById("city");
const addressInput = document.getElementById("address");

const editButton = document.getElementById("editProfileBtn");
const saveButton = document.getElementById("saveProfileBtn");
const cancelButton = document.getElementById("cancelProfileBtn");
const passwordButton = document.getElementById("openPasswordPopup");

// ================= PASSWORD ELEMENTS =================

const passwordPopup = document.getElementById("passwordPopup");
const passwordForm = document.getElementById("passwordForm");

const closePasswordPopup = document.getElementById("closePasswordPopup");

const currentPasswordInput = document.getElementById("currentPassword");
const newPasswordInput = document.getElementById("newPassword");
const confirmPasswordInput = document.getElementById("confirmPassword");

const changePasswordButton = document.getElementById("changePasswordBtn");

// ================= RESULT POPUP ELEMENTS =================

const resultPopup = document.getElementById("resultPopup");
const resultIcon = document.getElementById("resultIcon");
const resultTitle = document.getElementById("resultTitle");
const resultText = document.getElementById("resultText");
const closeResultPopup = document.getElementById("closeResultPopup");

// ================= VARIABLES =================

let originalProfile = {};

const editableInputs = {
    full_name: fullNameInput,
    email: emailInput,
    phone: phoneInput,
    city: cityInput,
    address: addressInput
};


// ================= RESULT POPUP =================

function showResultPopup(text, isSuccess = false) {

    resultTitle.textContent = isSuccess ? "Success!" : "Oops!";

    resultText.textContent = text;

    resultIcon.textContent = isSuccess ? "✓" : "✕";

    resultIcon.className = isSuccess
        ? "result-icon"
        : "result-icon error-icon";

    resultPopup.classList.add("active");

}


function closeResult() {

    resultPopup.classList.remove("active");

}


closeResultPopup.addEventListener("click", closeResult);


resultPopup.addEventListener("click", function (event) {

    if (event.target === resultPopup) {

        closeResult();

    }

});


// ================= REDIRECT =================

function redirectToLogin() {

    window.location.href = "auth.php?tab=login";

}


// ================= PROFILE DATA =================

function getProfileData() {

    const data = {};

    for (const key in editableInputs) {

        data[key] = editableInputs[key].value.trim();

    }

    return data;

}


// Save original profile values
function saveOriginalProfile() {

    originalProfile = getProfileData();

}


// Restore original profile values
function restoreOriginalProfile() {

    for (const key in editableInputs) {

        editableInputs[key].value = originalProfile[key] || "";

    }

}


// ================= EDIT MODE =================

function enableEditing() {

    Object.values(editableInputs).forEach(input => {

        input.disabled = false;

    });

    editButton.hidden = true;
    passwordButton.hidden = true;

    saveButton.hidden = false;
    cancelButton.hidden = false;

}


// Disable editing
function disableEditing() {

    Object.values(editableInputs).forEach(input => {

        input.disabled = true;

    });

    editButton.hidden = false;
    passwordButton.hidden = false;

    saveButton.hidden = true;
    cancelButton.hidden = true;

}


// Edit button
editButton.addEventListener("click", function () {

    saveOriginalProfile();

    enableEditing();

});


// Cancel button
cancelButton.addEventListener("click", function () {

    restoreOriginalProfile();

    disableEditing();

    showResultPopup("Changes cancelled.", true);

});


// ================= LOAD PROFILE =================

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
        cityInput.value = user.city || "";
        addressInput.value = user.address || "";

        // Save current database values
        saveOriginalProfile();

        disableEditing();

    } catch (error) {

        console.error("Profile Error:", error);

        showResultPopup(
            error.message || "Unable to load your profile.",
            false
        );

    }

}


// ================= UPDATE PROFILE =================

profileForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const currentData = getProfileData();

    // Get only changed fields
    const changedData = {};

    for (const key in currentData) {

        if (currentData[key] !== originalProfile[key]) {

            changedData[key] = currentData[key];

        }

    }


    // Check if anything changed
    if (Object.keys(changedData).length === 0) {

        showResultPopup("No changes were made.", true);

        return;

    }


    // Validate only changed fields
    for (const key in changedData) {

        if (changedData[key].trim() === "") {

            showResultPopup(
                `${key.replace("_", " ")} cannot be empty.`,
                false
            );

            return;

        }

    }


    // Validate email only if changed
    if (Object.hasOwn(changedData, "email")) {

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(changedData.email)) {

            showResultPopup(
                "Please enter a valid email.",
                false
            );

            return;

        }

    }


    // Validate phone only if changed
    if (Object.hasOwn(changedData, "phone")) {

        const phonePattern = /^01[0125][0-9]{8}$/;

        if (!phonePattern.test(changedData.phone)) {

            showResultPopup(
                "Please enter a valid Egyptian phone number (11 digits).",
                false
            );

            return;

        }

    }


    // ================= SEND CHANGED FIELDS =================

    try {

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        const response = await fetch(
            `${API_URL}?action=updateProfile`,
            {
                method: "POST",

                credentials: "include",

                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json"
                },

                // Send changed fields only
                body: JSON.stringify(changedData)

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


        // Reload updated data from database
        await loadProfile();

        showResultPopup(
            result.message || "Profile updated successfully!",
            true
        );


    } catch (error) {

        console.error("Update Profile Error:", error);

        showResultPopup(
            error.message || "Unable to update profile.",
            false
        );

    } finally {

        saveButton.disabled = false;

        saveButton.textContent = "Save Changes";

    }

});


// ================= CHANGE PASSWORD POPUP =================

passwordButton.addEventListener("click", function () {

    passwordPopup.classList.add("active");

    passwordForm.reset();

});


closePasswordPopup.addEventListener("click", function () {

    passwordPopup.classList.remove("active");

    passwordForm.reset();

});


passwordPopup.addEventListener("click", function (event) {

    if (event.target === passwordPopup) {

        passwordPopup.classList.remove("active");

        passwordForm.reset();

    }

});


// ================= CHANGE PASSWORD =================

passwordForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const currentPassword = currentPasswordInput.value;
    const newPassword = newPasswordInput.value;
    const confirmPassword = confirmPasswordInput.value;


    // Validate new password length
    if (newPassword.length < 8) {

        showResultPopup(
            "New password must be at least 8 characters.",
            false
        );

        return;

    }


    // Check password confirmation
    if (newPassword !== confirmPassword) {

        showResultPopup(
            "New password and confirmation do not match.",
            false
        );

        return;

    }


    // Check if new password is different
    if (newPassword === currentPassword) {

        showResultPopup(
            "New password must be different from current password.",
            false
        );

        return;

    }


    try {

        changePasswordButton.disabled = true;

        changePasswordButton.textContent = "Changing...";

        const response = await fetch(
            `${API_URL}?action=changePassword`,
            {
                method: "POST",

                credentials: "include",

                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json"
                },

                body: JSON.stringify({

                    current_password: currentPassword,

                    new_password: newPassword,

                    confirm_password: confirmPassword

                })

            }
        );

        const result = await response.json();

        if (response.status === 401) {

            redirectToLogin();
            return;

        }

        if (!response.ok || !result.success) {

            throw new Error(
                result.error || "Failed to change password."
            );

        }


        // Close password popup
        passwordPopup.classList.remove("active");

        passwordForm.reset();


        // Show success popup
        showResultPopup(
            result.message || "Password changed successfully!",
            true
        );


    } catch (error) {

        console.error("Change Password Error:", error);

        showResultPopup(
            error.message || "Unable to change password.",
            false
        );

    } finally {

        changePasswordButton.disabled = false;

        changePasswordButton.textContent = "Change Password";

    }

});


// ================= TOGGLE PASSWORD VISIBILITY =================

document.querySelectorAll(".toggle-password").forEach(button => {

    button.addEventListener("click", function () {

        const inputId = this.dataset.target;
        const passwordInput = document.getElementById(inputId);
        const icon = this.querySelector("i");

        if (!passwordInput || !icon) return;

        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");

            this.setAttribute("aria-label", "Hide password");

        } else {

            passwordInput.type = "password";

            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");

            this.setAttribute("aria-label", "Show password");

        }

    });

});


// ================= LOGOUT =================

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

            showResultPopup(
                result.error || "Failed to logout. Please try again.",
                false
            );

        }

    } catch (error) {

        console.error("Logout Error:", error);

        showResultPopup(
            "Something went wrong while logging out.",
            false
        );

    }

}

window.logout = logout;


// ================= INITIALIZE =================

document.addEventListener("DOMContentLoaded", function () {

    loadProfile();

});