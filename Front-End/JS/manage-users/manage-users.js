const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector("#searchInput");
const usersTable = document.querySelector("#usersTable");

const API_URL = "/Back-End/server.php";

let users = [];
let selectedRole = "All Users";
let selectedUserId = null;


// ==========================================
// Helper: Escape HTML
// ==========================================

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);

}


// ==========================================
// Load Users
// ==========================================

async function loadUsers() {

    try {

        const response = await fetch(
            `${API_URL}?action=getUsers`,
            {
                method: "GET",
                credentials: "include"
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Failed to load users.");
        }

        if (!Array.isArray(result)) {
            throw new Error("Invalid users response.");
        }

        users = result;

        filterUsers();

    } catch (error) {

        console.error("Load Users Error:", error);

        usersTable.innerHTML = `
            <tr>
                <td colspan="6">Failed to load users.</td>
            </tr>
        `;

        showNotification("error", error.message);

    }

}


// ==========================================
// Display Users
// ==========================================

function displayUsers(usersList) {

    usersTable.innerHTML = "";

    if (usersList.length === 0) {

        usersTable.innerHTML = `
            <tr>
                <td colspan="6">No users found.</td>
            </tr>
        `;

        return;

    }

    usersList.forEach(user => {

        const roleClass = user.role === "admin" ? "admin" : "customer";

        const row = document.createElement("tr");

        row.innerHTML = `

            <td>#U${String(user.user_id).padStart(2, "0")}</td>

            <td>${escapeHTML(user.full_name)}</td>

            <td>${escapeHTML(user.email)}</td>

            <td>
                <span class="role ${roleClass}">
                    ${escapeHTML(user.role)}
                </span>
            </td>

            <td>${escapeHTML(user.orders_count)}</td>

            <td>

                ${
                    Number(user.user_id) === CURRENT_USER_ID
                    ? `<span class="current-user">Current Account</span>`
                    : `
                        <button
                            class="btn-delete"
                            data-id="${Number(user.user_id)}"
                        >
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>
                    `
                }

            </td>

        `;

        usersTable.appendChild(row);

    });

}


// ==========================================
// Filter Users
// ==========================================

function filterUsers() {

    const searchText = searchInput.value.toLowerCase().trim();

    const filteredUsers = users.filter(user => {

        const matchesRole =

            selectedRole === "All Users" ||

            (selectedRole === "Customers" && user.role === "customer") ||

            (selectedRole === "Admins" && user.role === "admin");


        const matchesSearch =

            String(user.full_name ?? "").toLowerCase().includes(searchText) ||

            String(user.email ?? "").toLowerCase().includes(searchText) ||

            String(user.user_id).includes(searchText);


        return matchesRole && matchesSearch;

    });

    displayUsers(filteredUsers);

}


// ==========================================
// Tabs
// ==========================================

tabs.forEach(tab => {

    tab.addEventListener("click", () => {

        tabs.forEach(button => button.classList.remove("active"));

        tab.classList.add("active");

        selectedRole = tab.textContent.trim();

        filterUsers();

    });

});


// ==========================================
// Search
// ==========================================

searchInput.addEventListener("input", filterUsers);


// ==========================================
// Delete Confirmation Popup
// ==========================================

function openDeleteModal(userId) {

    const user = users.find(
        item => Number(item.user_id) === Number(userId)
    );

    if (!user) return;

    selectedUserId = userId;

    document.getElementById("deleteMessage").textContent =
        `Are you sure you want to delete ${user.full_name}? This action cannot be undone.`;

    document.getElementById("deleteModal").style.display = "flex";

}


function closeDeleteModal() {

    document.getElementById("deleteModal").style.display = "none";

    selectedUserId = null;

}


// ==========================================
// Notification Popup
// ==========================================

function showNotification(type, message, title = null) {

    const modal = document.getElementById("notificationModal");

    const box = modal.querySelector(".notification-box");

    const icon = document.getElementById("notificationIcon");

    const titleElement = document.getElementById("notificationTitle");

    const messageElement = document.getElementById("notificationMessage");


    const settings = {

        success: {
            title: "Success!",
            icon: "fa-solid fa-check"
        },

        error: {
            title: "Something Went Wrong!",
            icon: "fa-solid fa-xmark"
        }

    };


    const current = settings[type] || settings.error;

    box.className = `popup-box notification-box ${type}`;

    icon.innerHTML = `<i class="${current.icon}"></i>`;

    titleElement.textContent = title || current.title;

    messageElement.textContent = message;

    modal.style.display = "flex";

}


function closeNotification() {

    document.getElementById("notificationModal").style.display = "none";

}


// ==========================================
// Close Popups When Clicking Outside
// ==========================================

document.getElementById("deleteModal").addEventListener("click", function (event) {

    if (event.target === this) {
        closeDeleteModal();
    }

});


document.getElementById("notificationModal").addEventListener("click", function (event) {

    if (event.target === this) {
        closeNotification();
    }

});


// ==========================================
// Delete User
// ==========================================

usersTable.addEventListener("click", event => {

    const button = event.target.closest(".btn-delete");

    if (!button) return;

    openDeleteModal(button.dataset.id);

});


document.getElementById("confirmDeleteBtn").addEventListener("click", async function () {

    if (!selectedUserId) return;

    const userId = selectedUserId;

    const user = users.find(
        item => Number(item.user_id) === Number(userId)
    );

    if (!user) return;


    const deleteButton = this;

    deleteButton.disabled = true;

    deleteButton.textContent = "Deleting...";


    try {

        const response = await fetch(
            `${API_URL}?action=deleteUser`,
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    user_id: userId
                })
            }
        );


        const result = await response.json();


        if (!response.ok) {

            throw new Error(
                result.error || "Failed to delete user."
            );

        }


        closeDeleteModal();

        await loadUsers();

        showNotification(
            "success",
            `${user.full_name} has been deleted successfully.`
        );


    } catch (error) {

        console.error("Delete User Error:", error);

        closeDeleteModal();

        showNotification("error", error.message);

    } finally {

        deleteButton.disabled = false;

        deleteButton.textContent = "Delete";

    }

});


// ==========================================
// Start
// ==========================================

const CURRENT_USER_ID = Number(document.body.dataset.userId || 0);

loadUsers();