const tabs = document.querySelectorAll(".tabs button");
const searchInput = document.querySelector("#searchInput");
const usersTable = document.querySelector("#usersTable");

const API_URL = "/Back-End/server.php";

let users = [];
let selectedRole = "All Users";


// Get all users from database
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
            throw new Error(result.error || "Failed to load users");
        }

        users = result;

        displayUsers(users);

    } catch (error) {
        console.error("Load Users Error:", error);
        usersTable.innerHTML = `
            <tr>
                <td colspan="6">Failed to load users.</td>
            </tr>
        `;
    }
}


// Display users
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

            <td>${user.orders_count}</td>

            <td>
                <button class="btn-delete" data-id="${user.user_id}">
                    Delete
                </button>
            </td>
        `;

        usersTable.appendChild(row);
    });
}


// Prevent HTML injection in user data
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}


// Filter users
function filterUsers() {

    const searchText = searchInput.value.toLowerCase().trim();

    const filteredUsers = users.filter(user => {

        const matchesRole =
            selectedRole === "All Users" ||
            (selectedRole === "Customers" && user.role === "customer") ||
            (selectedRole === "Admins" && user.role === "admin");

        const matchesSearch =
            user.full_name.toLowerCase().includes(searchText) ||
            user.email.toLowerCase().includes(searchText) ||
            String(user.user_id).includes(searchText);

        return matchesRole && matchesSearch;
    });

    displayUsers(filteredUsers);
}


// Tabs
tabs.forEach(tab => {

    tab.addEventListener("click", () => {

        tabs.forEach(btn => btn.classList.remove("active"));

        tab.classList.add("active");

        selectedRole = tab.textContent.trim();

        filterUsers();
    });
});


// Search
searchInput.addEventListener("input", filterUsers);


// Delete user
usersTable.addEventListener("click", async event => {

    const button = event.target.closest(".btn-delete");

    if (!button) return;

    const userId = button.dataset.id;

    const user = users.find(u => String(u.user_id) === userId);

    if (!user) return;

    if (!confirm(`Are you sure you want to delete ${user.full_name}?`)) {
        return;
    }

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
            throw new Error(result.error || "Failed to delete user");
        }

        alert("User deleted successfully.");

        loadUsers();

    } catch (error) {

        console.error("Delete User Error:", error);

        alert(error.message);
    }
});


// Load users when page opens
loadUsers();