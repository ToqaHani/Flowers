const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const messagesTable = document.querySelector("tbody");
const filterButtons = document.querySelectorAll(".message-filters button");

let allMessages = [];
let currentFilter = "all";


// ==========================================
// Escape HTML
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
// Message Details Popup
// ==========================================

function closeMessageDetails() {

    document.getElementById("messageDetailsModal").style.display = "none";

}


// ==========================================
// Close Popups When Clicking Outside
// ==========================================

document.getElementById("messageDetailsModal").addEventListener("click", function (event) {

    if (event.target === this) {
        closeMessageDetails();
    }

});


document.getElementById("notificationModal").addEventListener("click", function (event) {

    if (event.target === this) {
        closeNotification();
    }

});


// ==========================================
// Message Status Filters
// ==========================================

filterButtons.forEach(button => {

    button.addEventListener("click", () => {

        currentFilter = button.dataset.status;

        filterButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        filterMessages();

    });

});


// ==========================================
// Load All Messages
// ==========================================

async function loadMessages() {

    try {

        const response = await fetch(`${API_URL}?action=allMessages`, {

            method: "GET",

            credentials: "include"

        });


        const result = await response.json();


        if (!response.ok || !result.success) {

            throw new Error(result.message || "Failed to load messages.");

        }


        allMessages = result.messages || [];

        filterMessages();


    } catch (error) {

        console.error("Error loading messages:", error);

        messagesTable.innerHTML = `

            <tr>
                <td colspan="6">Failed to load messages.</td>
            </tr>

        `;

        showNotification("error", error.message);

    }

}


// ==========================================
// Filter Messages
// ==========================================

function filterMessages() {

    let filteredMessages = allMessages;


    if (currentFilter !== "all") {

        filteredMessages = allMessages.filter(message => {

            return (message.status ?? "").toLowerCase() === currentFilter;

        });

    }


    displayMessages(filteredMessages);

}


// ==========================================
// Display Messages
// ==========================================

function displayMessages(messages) {

    messagesTable.innerHTML = "";


    if (messages.length === 0) {

        messagesTable.innerHTML = `

            <tr>
                <td colspan="6">No messages found.</td>
            </tr>

        `;

        return;

    }


    messages.forEach(message => {

        const row = document.createElement("tr");

        const date = new Date(message.created_at).toLocaleDateString();

        const status = String(message.status ?? "").toLowerCase();


        row.innerHTML = `

            <td>${escapeHTML(message.name)}</td>

            <td>${escapeHTML(message.email)}</td>

            <td>${escapeHTML(message.subject)}</td>

            <td>${escapeHTML(date)}</td>

            <td>

                <button
                    class="btn-view"
                    onclick="viewMessage(${Number(message.message_id)})"
                >

                    <i class="fa-regular fa-eye"></i>
                    View

                </button>

            </td>

            <td>

                <span class="message-status ${escapeHTML(status)}">

                    ${escapeHTML(message.status)}

                </span>

            </td>

        `;


        messagesTable.appendChild(row);

    });

}


// ==========================================
// View Message Details
// ==========================================

async function viewMessage(id) {

    try {

        const response = await fetch(

            `${API_URL}?action=messageDetails&id=${encodeURIComponent(id)}`,

            {

                method: "GET",

                credentials: "include"

            }

        );


        const result = await response.json();


        if (!response.ok || !result.success) {

            throw new Error(result.message || "Failed to load message.");

        }


        const message = result.message;


        const content = document.getElementById("messageDetailsContent");


        content.innerHTML = `

            <div class="message-info">

                <label>Name</label>

                <span>${escapeHTML(message.name)}</span>

            </div>


            <div class="message-info">

                <label>Email</label>

                <span>${escapeHTML(message.email)}</span>

            </div>


            <div class="message-info">

                <label>Subject</label>

                <span>${escapeHTML(message.subject)}</span>

            </div>


            <div class="message-info">

                <label>Date</label>

                <span>${escapeHTML(new Date(message.created_at).toLocaleDateString())}</span>

            </div>


            <div class="message-info">

                <label>Message</label>

                <div class="message-text">${escapeHTML(message.message)}</div>

            </div>


            <div class="message-info">

                <label>Status</label>

                <span class="message-status ${escapeHTML(String(message.status).toLowerCase())}">

                    ${escapeHTML(message.status)}

                </span>

            </div>

        `;


        document.getElementById("messageDetailsModal").style.display = "flex";


        // Reload messages to show updated status

        await loadMessages();


    } catch (error) {

        console.error("Error loading message details:", error);

        showNotification("error", error.message);

    }

}


// ==========================================
// Start
// ==========================================

loadMessages();