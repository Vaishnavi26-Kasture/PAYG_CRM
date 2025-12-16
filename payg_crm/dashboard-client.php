<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - PayG CRM</title>

    <!-- Load config FIRST (only once) -->
    <script src="js/config.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        #chat-widget-overlay, .chat-overlay { pointer-events: none !important; }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-blue-50 to-indigo-50 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <div class="flex items-center">
            <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-blue-600 text-white rounded-lg flex items-center justify-center">
                <i class="fas fa-user"></i>
            </div>
            <span class="ml-3 text-xl font-bold text-gray-800">PayG CRM</span>
            <span class="ml-3 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                CLIENT PORTAL
            </span>
        </div>

        <div class="text-right">
            <div id="clientName" class="font-semibold text-gray-900"></div>
            <div id="clientBusiness" class="text-gray-500 text-sm"></div>
        </div>

        <button onclick="logout()" class="text-gray-600 hover:text-red-600">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </div>
</nav>


<!-- MAIN PAGE CONTENT -->
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Welcome -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-900">Welcome to Your Support Portal</h1>
        <p class="text-gray-600 mt-2 text-lg">Manage your support tickets easily</p>
    </div>


    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="p-6 bg-white border-l-4 border-blue-500 rounded-xl shadow">
            <p class="text-gray-600 text-sm">Open Tickets</p>
            <p id="openTickets" class="text-3xl font-bold text-blue-600">0</p>
        </div>

        <div class="p-6 bg-white border-l-4 border-purple-500 rounded-xl shadow">
            <p class="text-gray-600 text-sm">In Progress</p>
            <p id="inProgressTickets" class="text-3xl font-bold text-purple-600">0</p>
        </div>

        <div class="p-6 bg-white border-l-4 border-green-500 rounded-xl shadow">
            <p class="text-gray-600 text-sm">Resolved</p>
            <p id="resolvedTickets" class="text-3xl font-bold text-green-600">0</p>
        </div>

        <div class="p-6 bg-white border-l-4 border-indigo-500 rounded-xl shadow">
            <p class="text-gray-600 text-sm">Total Tickets</p>
            <p id="totalTickets" class="text-3xl font-bold text-indigo-600">0</p>
        </div>
    </div>


    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 p-6 rounded-xl text-white mb-10">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button onclick="openNewTicketModal()" class="p-4 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg">
                <i class="fas fa-plus-circle text-3xl mb-2"></i>
                <p>Create Ticket</p>
            </button>

            <button onclick="window.location.href='knowledge-base.php'" class="p-4 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg">
                <i class="fas fa-book text-3xl mb-2"></i>
                <p>Knowledge Base</p>
            </button>

            <button onclick="openChatWidget()" class="p-4 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg">
                <i class="fas fa-comments text-3xl mb-2"></i>
                <p>Live Chat</p>
            </button>

            <button onclick="window.location.href='whatsapp-chat.php'" class="p-4 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg">
                <i class="fab fa-whatsapp text-3xl mb-2"></i>
                <p>WhatsApp</p>
            </button>
        </div>
    </div>


    <!-- My Tickets Area -->
    <div class="bg-white p-6 rounded-xl shadow mb-10">
        <h2 class="text-2xl font-bold mb-6"><i class="fas fa-list text-green-600"></i> My Tickets</h2>
        <div id="ticketsContainer"></div>
    </div>

</div>



<!-- NEW TICKET MODAL -->
<div id="newTicketModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[10000] flex justify-center items-center">
    <div class="bg-white p-8 rounded-xl max-w-xl w-full shadow-xl">

        <h2 class="text-2xl font-bold mb-6">Create New Ticket</h2>

        <form id="newTicketForm" onsubmit="submitNewTicket(event)">

            <label class="block font-semibold">Ticket Type</label>
            <select id="ticketType" required class="w-full p-3 border rounded mb-4">
                <option value="">Select...</option>
                <option value="1">Product Inquiry</option>
                <option value="2">Technical Issue</option>
            </select>

            <label class="block font-semibold">Priority</label>
            <select id="priority" required class="w-full p-3 border rounded mb-4">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>

            <label class="block font-semibold">Subject</label>
            <input id="subject" required class="w-full p-3 border rounded mb-4">

            <label class="block font-semibold">Description</label>
            <textarea id="description" rows="4" required class="w-full p-3 border rounded mb-4"></textarea>

            <div class="flex gap-4">
                <button class="flex-1 bg-green-600 hover:bg-green-700 text-white p-3 rounded">
                    Submit Ticket
                </button>

                <button type="button" onclick="closeNewTicketModal()" class="p-3 border rounded">
                    Cancel
                </button>
            </div>

        </form>
    </div>
</div>



<!-- CHAT WIDGET -->
<script type="module" src="chat-widget.js" defer></script>


<script>
let currentUser = null;
let allTickets = [];

document.addEventListener("DOMContentLoaded", init);

async function init() {
    const local = localStorage.getItem("user");
    if (!local) return location.href = "login-unified.php";

    currentUser = JSON.parse(local);

    // Fill header
    document.getElementById("clientName").textContent = currentUser.name;
    document.getElementById("clientBusiness").textContent = currentUser.client.business_name;

    await loadMyTickets();
}



async function loadMyTickets() {
    const res = await apiFetch("tickets/my-tickets", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            user_type: "client",
            user_id: currentUser.client.id     // FIXED
        })
    });

    allTickets = res.tickets || [];
    updateStats();
    renderTickets();
}



function updateStats() {
    document.getElementById("openTickets").textContent =
        allTickets.filter(t => t.status === "open").length;

    document.getElementById("inProgressTickets").textContent =
        allTickets.filter(t => t.status === "in_progress").length;

    document.getElementById("resolvedTickets").textContent =
        allTickets.filter(t => t.status === "resolved").length;

    document.getElementById("totalTickets").textContent = allTickets.length;
}



function renderTickets() {
    const c = document.getElementById("ticketsContainer");
    c.innerHTML = "";

    if (allTickets.length === 0) {
        c.innerHTML = `<p class="text-gray-500 text-center py-10">No tickets yet</p>`;
        return;
    }

    allTickets.forEach(t => {
        c.innerHTML += `
            <div class="border p-5 rounded-lg mb-4 shadow">
                <div class="flex justify-between">
                    <h3 class="font-bold text-lg">${t.ticket_number}</h3>
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded">${t.status}</span>
                </div>
                <p class="text-gray-800 mt-2">${t.subject}</p>
                <p class="text-gray-500 text-sm">${t.created_at}</p>
            </div>
        `;
    });
}



function openNewTicketModal() {
    document.getElementById("newTicketModal").classList.remove("hidden");
}

function closeNewTicketModal() {
    document.getElementById("newTicketModal").classList.add("hidden");
}



async function submitNewTicket(e) {
    e.preventDefault();

    const payload = {
        client_id: currentUser.client.id,            // FIXED
        customer_name: currentUser.name,            // FIXED
        customer_email: currentUser.email,          // FIXED
        customer_phone: currentUser.phone || null,

        subject: document.getElementById("subject").value,
        description: document.getElementById("description").value,
        ticket_type_id: document.getElementById("ticketType").value,
        priority: document.getElementById("priority").value,
        channel: "web"
    };

    const res = await apiFetch("tickets", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(payload)
    });

    if (res.success) {
        alert("Ticket Created: " + res.ticket.ticket_number);
        closeNewTicketModal();
        loadMyTickets();
    }
}



function logout() {
    localStorage.clear();
    location.href = "login-unified.php";
}

</script>

</body>
</html>
