const API_URL = "http://127.0.0.1:8000/Back-End/server.php";

const messagesTable = document.querySelector("tbody");
const filterButtons = document.querySelectorAll(".message-filters button");

let allMessages = [];
let currentFilter = "all";


// ==========================================
// Message Status Filters
// ==========================================

filterButtons.forEach(button => {

    button.addEventListener("click", () => {

        currentFilter = button.dataset.status;

        // Update active button
        filterButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        button.classList.add("active");

        // Apply filter
        filterMessages();
    });
});


// ==========================================
// Load all messages
// ==========================================

async function loadMessages() {

    try {
        const response = await fetch(`${API_URL}?action=allMessages`, {
            method: "GET",
            credentials: "include"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Failed to load messages");
        }

        allMessages = result.messages;

        filterMessages();

    } catch (error) {

        console.error("Error loading messages:", error);

        messagesTable.innerHTML = `
            <tr>
                <td colspan="6">Failed to load messages.</td>
            </tr>
        `;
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
// Display messages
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

        row.innerHTML = `
            <td>${escapeHTML(message.name)}</td>
            <td>${escapeHTML(message.email)}</td>
            <td>${escapeHTML(message.subject)}</td>
            <td>${date}</td>
            <td>
                <button class="btn-view" onclick="viewMessage(${Number(message.message_id)})">
                    View
                </button>
            </td>
            <td>${escapeHTML(message.status)}</td>
        `;

        messagesTable.appendChild(row);
    });
}


// ==========================================
// View message details
// ==========================================

async function viewMessage(id) {

    try {
        const response = await fetch(
            `${API_URL}?action=messageDetails&id=${id}`,
            {
                method: "GET",
                credentials: "include"
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Failed to load message");
        }

        const message = result.message;

        alert(`
Name: ${message.name}
Email: ${message.email}
Subject: ${message.subject}

Message:
${message.message}

Status: ${message.status}
        `);

        // Reload messages to show updated status
        await loadMessages();

    } catch (error) {

        console.error("Error loading message details:", error);

        alert(error.message);
    }
}


// ==========================================
// Escape HTML
// ==========================================

function escapeHTML(value) {

    const div = document.createElement("div");

    div.textContent = value ?? "";

    return div.innerHTML;
}


// ==========================================
// Start
// ==========================================

loadMessages();