<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .notification-item {
            transition: all 0.3s ease;
        }
        .notification-item:hover {
            background-color: #f9fafb;
        }
        .notification-item.unread {
            background-color: #eff6ff;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/dashboard.php" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-indigo-600"></i>
                        <span class="text-gray-700 font-semibold">Back to Dashboard</span>
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="markAllAsRead()" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                        <i class="fas fa-check-double mr-2"></i>Mark all as read
                    </button>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                        <span id="agentName" class="text-gray-700 font-medium">Agent</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-bell text-indigo-600 mr-3"></i>
                Notifications
            </h1>
            <p class="text-gray-600">Stay updated with your latest activities</p>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="flex border-b">
                <button onclick="filterNotifications('all')" class="flex-1 px-6 py-4 text-center font-semibold text-indigo-600 border-b-2 border-indigo-600">
                    All <span class="ml-2 px-2 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs">15</span>
                </button>
                <button onclick="filterNotifications('unread')" class="flex-1 px-6 py-4 text-center font-semibold text-gray-600 hover:text-indigo-600">
                    Unread <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">3</span>
                </button>
                <button onclick="filterNotifications('tickets')" class="flex-1 px-6 py-4 text-center font-semibold text-gray-600 hover:text-indigo-600">
                    Tickets
                </button>
                <button onclick="filterNotifications('mentions')" class="flex-1 px-6 py-4 text-center font-semibold text-gray-600 hover:text-indigo-600">
                    Mentions
                </button>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="space-y-4" id="notificationsList">
            <!-- New Ticket Assignment -->
            <div class="notification-item unread bg-white rounded-lg shadow-md p-6 cursor-pointer" onclick="viewNotification(1)">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">New Ticket Assigned</h3>
                            <span class="text-xs text-gray-500">2 min ago</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">
                            Ticket <span class="font-semibold text-indigo-600">#TKT-2025-0142</span> has been assigned to you: "Payment gateway integration issue"
                        </p>
                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full">High Priority</span>
                            <span><i class="fas fa-user mr-1"></i>John Smith</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ticket Status Change -->
            <div class="notification-item bg-white rounded-lg shadow-md p-6 cursor-pointer" onclick="viewNotification(2)">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">Ticket Resolved</h3>
                            <span class="text-xs text-gray-500">15 min ago</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">
                            Ticket <span class="font-semibold text-indigo-600">#TKT-2025-0138</span> has been marked as resolved
                        </p>
                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                            <span><i class="fas fa-star text-yellow-500 mr-1"></i>Customer rated 5/5</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mention in Comment -->
            <div class="notification-item unread bg-white rounded-lg shadow-md p-6 cursor-pointer" onclick="viewNotification(3)">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-at text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">You were mentioned</h3>
                            <span class="text-xs text-gray-500">1 hour ago</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">
                            <span class="font-semibold">Sarah Williams</span> mentioned you in a comment on <span class="font-semibold text-indigo-600">#TKT-2025-0135</span>
                        </p>
                        <p class="text-gray-500 text-sm italic">"@you Could you help with the API integration part?"</p>
                    </div>
                </div>
            </div>

            <!-- SLA Warning -->
            <div class="notification-item unread bg-white rounded-lg shadow-md p-6 cursor-pointer" onclick="viewNotification(4)">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-orange-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">SLA Warning</h3>
                            <span class="text-xs text-gray-500">2 hours ago</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">
                            Ticket <span class="font-semibold text-indigo-600">#TKT-2025-0140</span> SLA breach in 30 minutes
                        </p>
                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                            <span class="px-2 py-1 bg-orange-100 text-orange-800 rounded-full">Action Required</span>
                            <span><i class="far fa-clock mr-1"></i>30 min remaining</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- New Message -->
            <div class="notification-item bg-white rounded-lg shadow-md p-6 cursor-pointer" onclick="viewNotification(5)">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comment text-indigo-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">New Customer Message</h3>
                            <span class="text-xs text-gray-500">3 hours ago</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">
                            <span class="font-semibold">Alex Johnson</span> sent a new message on WhatsApp
                        </p>
                        <p class="text-gray-500 text-sm">"Hi, I need help with my recent order..."</p>
                    </div>
                </div>
            </div>

            <!-- System Update -->
            <div class="notification-item bg-white rounded-lg shadow-md p-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle text-gray-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">System Update</h3>
                            <span class="text-xs text-gray-500">1 day ago</span>
                        </div>
                        <p class="text-gray-600 text-sm">
                            New feature: AI-powered ticket routing is now available. Check your settings to enable it.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Announcement -->
            <div class="notification-item bg-white rounded-lg shadow-md p-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullhorn text-yellow-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-800">Team Announcement</h3>
                            <span class="text-xs text-gray-500">2 days ago</span>
                        </div>
                        <p class="text-gray-600 text-sm">
                            Team meeting scheduled for Friday at 3:00 PM to discuss Q1 performance metrics.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Load More -->
        <div class="text-center mt-8">
            <button onclick="loadMore()" class="px-6 py-3 border-2 border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 font-semibold">
                <i class="fas fa-sync-alt mr-2"></i>Load More
            </button>
        </div>
    </div>

    <!-- Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        // Load agent info
        const agentData = JSON.parse(localStorage.getItem('agent') || '{"name":"Agent"}');
        document.getElementById('agentName').textContent = agentData.name;

        function filterNotifications(type) {
            // Update tab styles
            document.querySelectorAll('button').forEach(btn => {
                if (btn.textContent.toLowerCase().includes(type)) {
                    btn.classList.add('text-indigo-600', 'border-b-2', 'border-indigo-600');
                    btn.classList.remove('text-gray-600');
                } else if (btn.onclick && btn.onclick.toString().includes('filterNotifications')) {
                    btn.classList.remove('text-indigo-600', 'border-b-2', 'border-indigo-600');
                    btn.classList.add('text-gray-600');
                }
            });

            // Filter logic would be implemented here
            console.log(`Filtering notifications by: ${type}`);
        }

        function viewNotification(id) {
            console.log(`Viewing notification: ${id}`);
            // Mark as read and navigate to relevant page
        }

        async function markAllAsRead() {
            try {
                const data = await apiFetch('notifications/mark-read', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ mark_all: true })
                });


                if (data.success) {
                    // Remove unread class from all notifications
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                    });
                    alert('All notifications marked as read');
                }
            } catch (error) {
                console.error('Error marking notifications as read:', error);
            }
        }

        function loadMore() {
            alert('Loading more notifications...');
            // Would fetch and append more notifications
        }
    </script>
    <script src="js/config.js"></script>
</body>
</html>
