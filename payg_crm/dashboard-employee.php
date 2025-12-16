<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sla-timer { animation: pulse 2s infinite; }
        .sla-critical { color: #dc2626; font-weight: 700; }
        .sla-warning { color: #f59e0b; font-weight: 600; }
        .sla-good { color: #10b981; font-weight: 500; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-headset"></i>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">PayG CRM</span>
                    <span class="ml-3 px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                        EMPLOYEE
                    </span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div id="employeeInfo" class="text-right">
                        <div class="text-sm font-semibold text-gray-800"></div>
                        <div class="text-xs text-gray-500"></div>
                    </div>
                    <button onclick="logout()" class="text-gray-600 hover:text-red-600">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                <i class="fas fa-tachometer-alt text-indigo-600"></i> Employee Dashboard
            </h1>
            <p class="text-gray-600">Manage your assigned tickets and monitor SLA compliance</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">My Open Tickets</p>
                        <p id="myOpenTickets" class="text-3xl font-bold text-gray-800 mt-1">0</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-4">
                        <i class="fas fa-ticket-alt text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">SLA At Risk</p>
                        <p id="slaAtRisk" class="text-3xl font-bold text-yellow-600 mt-1">0</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-4">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Escalated</p>
                        <p id="escalatedTickets" class="text-3xl font-bold text-red-600 mt-1">0</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-4">
                        <i class="fas fa-arrow-up text-red-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Resolved Today</p>
                        <p id="resolvedToday" class="text-3xl font-bold text-green-600 mt-1">0</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-4">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-8 text-white">
            <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <button onclick="window.location.href='new-ticket.php'" 
                    class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
                    <i class="fas fa-plus-circle text-3xl mb-2"></i>
                    <p class="text-sm font-semibold">New Ticket</p>
                </button>
                <button onclick="window.location.href='search-customer.php'"
                    class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <p class="text-sm font-semibold">Search Customer</p>
                </button>
                <button onclick="window.location.href='knowledge-base.php'"
                    class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
                    <i class="fas fa-book text-3xl mb-2"></i>
                    <p class="text-sm font-semibold">Knowledge Base</p>
                </button>
                <button onclick="window.location.href='reports.php'"
                    class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition">
                    <i class="fas fa-chart-bar text-3xl mb-2"></i>
                    <p class="text-sm font-semibold">Reports</p>
                </button>
                <button id="settingsButton" onclick="window.location.href='settings-departments.php'" 
                    class="bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg p-4 text-center transition hidden">
                    <i class="fas fa-cog text-3xl mb-2"></i>
                    <p class="text-sm font-semibold">Settings</p>
                </button>
            </div>
        </div>

        <!-- My Assigned Tickets -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-clipboard-list text-indigo-600"></i> My Assigned Tickets
                </h2>
                <div class="flex space-x-2">
                    <button onclick="filterTickets('all')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-indigo-600 text-white">
                        All
                    </button>
                    <button onclick="filterTickets('critical')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        Critical
                    </button>
                    <button onclick="filterTickets('escalated')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        Escalated
                    </button>
                </div>
            </div>

            <div id="ticketsTable" class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Ticket</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Subject</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Priority</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">SLA Response</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">SLA Resolution</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ticketsBody" class="divide-y divide-gray-200">
                        <!-- Tickets will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Department Overview (for Supervisors/Managers) -->
        <div id="departmentSection" class="hidden bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                <i class="fas fa-users text-purple-600"></i> Department Overview
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border rounded-lg p-4">
                    <p class="text-gray-600 text-sm font-medium mb-2">Department Performance</p>
                    <canvas id="departmentChart"></canvas>
                </div>
                <div class="border rounded-lg p-4">
                    <p class="text-gray-600 text-sm font-medium mb-2">Employee Workload</p>
                    <div id="employeeWorkload" class="space-y-2">
                        <!-- Employee workload will be loaded here -->
                    </div>
                </div>
                <div class="border rounded-lg p-4">
                    <p class="text-gray-600 text-sm font-medium mb-2">SLA Compliance</p>
                    <canvas id="slaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentUser = null;
        let allTickets = [];

        // Initialize dashboard
        async function init() {
            // Get user from localStorage
            const userData = localStorage.getItem('user');
            if (!userData) {
                window.location.href = 'login-unified.php';
                return;
            }

            currentUser = JSON.parse(userData);
            
            // Verify user type
            if (currentUser.user_type !== 'employee') {
                alert('Access denied. This dashboard is for employees only.');
                window.location.href = 'login-unified.php';
                return;
            }

            // Display employee info
            const employeeInfo = document.getElementById('employeeInfo');
            employeeInfo.querySelector('.text-sm').textContent = currentUser.name;
            employeeInfo.querySelector('.text-xs').textContent = 
                `${currentUser.employee.designation} - ${currentUser.employee.department_name || 'No Department'}`;

            // Show department section for supervisors/managers
            if (currentUser.employee.role === 'supervisor' || currentUser.employee.role === 'manager' || currentUser.employee.role === 'admin') {
                document.getElementById('departmentSection').classList.remove('hidden');
            }

            // Show settings button for admin users
            if (currentUser.employee.role === 'admin') {
                document.getElementById('settingsButton').classList.remove('hidden');
            }

            // Load tickets
            await loadMyTickets();
        }

        // Load employee's tickets
        async function loadMyTickets() {
            try {
                const data = await apiFetch('tickets/my-tickets', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_type: 'employee', user_id: currentUser.id })
                });

                if (data.success) {
                    allTickets = data.tickets;
                    displayTickets(allTickets);
                    updateStats();
                }
            } catch (error) {
                console.error('Error loading tickets:', error);
            }
        }

        // Display tickets
        function displayTickets(tickets) {
            const tbody = document.getElementById('ticketsBody');
            tbody.innerHTML = '';

            if (tickets.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>No tickets assigned</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tickets.forEach(ticket => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                
                // Calculate SLA status
                const responseSLA = calculateSLAStatus(ticket.sla_response_due);
                const resolutionSLA = calculateSLAStatus(ticket.sla_resolution_due);

                tr.innerHTML = `
                    <td class="px-4 py-3">
                        <span class="font-semibold text-indigo-600">${ticket.ticket_number}</span>
                        ${ticket.escalation_level ? `<span class="ml-2 px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full">
                            <i class="fas fa-arrow-up"></i> L${ticket.escalation_level}
                        </span>` : ''}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">${ticket.client_name}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${ticket.subject}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            ${ticket.priority === 'critical' ? 'bg-red-100 text-red-700' :
                              ticket.priority === 'high' ? 'bg-orange-100 text-orange-700' :
                              ticket.priority === 'medium' ? 'bg-yellow-100 text-yellow-700' :
                              'bg-green-100 text-green-700'}">
                            ${ticket.priority.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            ${ticket.status === 'open' ? 'bg-blue-100 text-blue-700' :
                              ticket.status === 'in_progress' ? 'bg-purple-100 text-purple-700' :
                              ticket.status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                              'bg-green-100 text-green-700'}">
                            ${ticket.status.replace('_', ' ').toUpperCase()}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="${responseSLA.className}">
                            ${responseSLA.timeLeft}
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="${resolutionSLA.className}">
                            ${resolutionSLA.timeLeft}
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <button onclick="viewTicket(${ticket.id})" 
                            class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                            View
                        </button>
                    </td>
                `;

                tbody.appendChild(tr);
            });
        }

        // Calculate SLA status
        function calculateSLAStatus(dueDate) {
            if (!dueDate) return { className: 'text-gray-500', timeLeft: 'No SLA' };

            const now = new Date();
            const due = new Date(dueDate);
            const diff = due - now;
            const minutes = Math.floor(diff / 60000);

            if (minutes < 0) {
                return { 
                    className: 'sla-timer sla-critical', 
                    timeLeft: `Overdue by ${Math.abs(minutes)} min` 
                };
            } else if (minutes < 30) {
                return { 
                    className: 'sla-timer sla-critical', 
                    timeLeft: `${minutes} min left` 
                };
            } else if (minutes < 120) {
                return { 
                    className: 'sla-timer sla-warning', 
                    timeLeft: `${Math.floor(minutes / 60)}h ${minutes % 60}m left` 
                };
            } else {
                const hours = Math.floor(minutes / 60);
                return { 
                    className: 'sla-good', 
                    timeLeft: `${hours}h ${minutes % 60}m left` 
                };
            }
        }

        // Update stats
        function updateStats() {
            const openTickets = allTickets.filter(t => t.status === 'open' || t.status === 'in_progress').length;
            const slaAtRisk = allTickets.filter(t => {
                const minutes = Math.floor((new Date(t.sla_resolution_due) - new Date()) / 60000);
                return minutes < 120 && minutes > 0;
            }).length;
            const escalated = allTickets.filter(t => t.escalation_level > 0).length;

            document.getElementById('myOpenTickets').textContent = openTickets;
            document.getElementById('slaAtRisk').textContent = slaAtRisk;
            document.getElementById('escalatedTickets').textContent = escalated;
            document.getElementById('resolvedToday').textContent = '0'; // Would need backend data
        }

        // Filter tickets
        function filterTickets(filter) {
            let filtered = allTickets;
            
            if (filter === 'critical') {
                filtered = allTickets.filter(t => t.priority === 'critical');
            } else if (filter === 'escalated') {
                filtered = allTickets.filter(t => t.escalation_level > 0);
            }

            displayTickets(filtered);

            // Update button styles
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            event.target.classList.remove('bg-gray-200', 'text-gray-700');
            event.target.classList.add('bg-indigo-600', 'text-white');
        }

        // View ticket details
        function viewTicket(ticketId) {
            window.location.href = `ticket-view.php?id=${ticketId}`;
        }

        // Logout
        function logout() {
            localStorage.removeItem('user');
            localStorage.removeItem('userType');
            window.location.href = 'login-unified.php';
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', init);

        // Refresh SLA timers every 30 seconds
        setInterval(() => {
            if (allTickets.length > 0) {
                displayTickets(allTickets);
            }
        }, 30000);
    </script>
    <script src="js/config.js"></script>
</body>
</html>
