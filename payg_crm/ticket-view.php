<?php
// Basic security
if (!isset($_GET['id'])) {
    die("Ticket ID missing");
}
$ticketId = intval($_GET['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?php echo $ticketId; ?> - PayG CRM</title>

    <script src="js/config.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 min-h-screen">

    <!-- NAV -->
    <nav class="bg-white shadow-sm border-b border-gray-200 p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-r from-green-500 to-blue-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-800">PayG CRM</h1>
            </div>

            <button onclick="window.history.back()" class="text-gray-700 hover:text-blue-600">
                <i class="fas fa-arrow-left"></i> Back
            </button>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="max-w-6xl mx-auto px-4 py-8">

        <!-- Ticket Header -->
        <div id="ticketHeader" class="bg-white border rounded-xl p-6 shadow-sm mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                <i class="fas fa-ticket-alt text-blue-600"></i>
                Ticket #<?php echo $ticketId; ?>
            </h2>
            <p class="text-gray-600">Loading ticket details...</p>
        </div>

        <!-- Interactions -->
        <div class="bg-white border rounded-xl p-6 shadow-sm">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-comments text-green-600"></i> Interactions
            </h3>

            <div id="interactionsList" class="space-y-4 text-gray-700">
                <p class="text-gray-500">Loading interactions...</p>
            </div>

            <!-- Add Comment -->
            <div class="mt-6 border-t pt-6">
                <h4 class="font-semibold text-gray-800 mb-2">Add Comment</h4>
                <textarea id="commentBox" rows="4"
                    class="w-full p-3 border rounded-lg"></textarea>

                <button onclick="submitComment()"
                    class="mt-3 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-paper-plane mr-1"></i> Submit
                </button>
            </div>
        </div>

    </div>

<script>
const ticketId = <?php echo $ticketId; ?>;

// Load Ticket
async function loadTicket() {
    try {
        console.log("Calling:", `${API_BASE}/tickets/view?id=${ticketId}`);

        const data = await apiFetch(`tickets/view?id=${ticketId}`, { method: "GET" });

        const box = document.getElementById("ticketHeader");

        if (!data.success) {
            box.innerHTML = `<p class="text-red-600">Ticket not found</p>`;
            return;
        }

        const t = data.ticket;

        box.innerHTML = `
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-1">${t.subject}</h2>
                    <p class="text-gray-600">${t.description || "No description"}</p>
                </div>
                <span class="px-4 py-1 rounded-full bg-blue-100 text-blue-700 font-semibold">
                    ${t.status.toUpperCase()}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4 text-gray-700">
                <p><strong>Priority:</strong> ${t.priority}</p>
                <p><strong>Channel:</strong> ${t.channel}</p>
                <p><strong>Type:</strong> ${t.ticket_type_name || "N/A"}</p>
                <p><strong>Department:</strong> ${t.department_name || "Unassigned"}</p>
                <p><strong>Assigned to:</strong> ${t.employee_name || "Unassigned"}</p>
                <p><strong>Created:</strong> ${t.created_at}</p>
            </div>
        `;
    }
    catch (e) {
        console.error("ERROR loading ticket:", e);
    }
}

// Load Interactions
async function loadInteractions() {
    try {
        console.log("Calling:", `${API_BASE}/tickets/interactions?ticket_id=${ticketId}`);

        const data = await apiFetch(`tickets/interactions?ticket_id=${ticketId}`, { method: "GET" });

        const box = document.getElementById("interactionsList");

        if (!data.success || !data.interactions.length) {
            box.innerHTML = `<p class="text-gray-500">No interactions yet.</p>`;
            return;
        }

        box.innerHTML = "";

        data.interactions.forEach(i => {
            const item = document.createElement("div");
            item.className = "border p-4 rounded-lg bg-gray-50";

            item.innerHTML = `
                <p class="text-sm text-gray-500">${i.created_at}</p>
                <p class="mt-1"><strong>${i.user_type}:</strong> ${i.message}</p>
            `;

            box.appendChild(item);
        });

    } catch (e) {
        console.error("ERROR loading interactions:", e);
    }
}

// Submit Comment
async function submitComment() {
    const message = document.getElementById("commentBox").value.trim();
    if (!message) return alert("Enter a comment");

    const user = JSON.parse(localStorage.getItem("user"));
    if (!user) return alert("You are not logged in");

    const body = {
        ticket_id: ticketId,
        user_id: user.id,
        user_type: user.user_type,
        message
    };

    console.log("Posting:", body);

    const data = await apiFetch("tickets/interactions", {
        method: "POST",
        body: JSON.stringify(body),
        headers: { "Content-Type": "application/json" }
    });

    if (data.success) {
        document.getElementById("commentBox").value = "";
        loadInteractions();
    } else {
        alert("Failed to add comment");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    loadTicket();
    loadInteractions();
});
</script>

</body>
</html>
