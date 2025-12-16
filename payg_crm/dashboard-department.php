<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Dashboard - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .metric-card {
            transition: transform 0.2s;
        }
        .metric-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">PayG CRM</span>
                    <span class="ml-3 px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">
                        DEPARTMENT ADMIN
                    </span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div id="deptInfo" class="text-right">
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
                <i class="fas fa-building text-purple-600"></i> Department Dashboard
            </h1>
            <p id="departmentName" class="text-gray-600 text-lg"></p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="metric-card bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Employees</p>
                        <p id="totalEmployees" class="text-3xl font-bold text-gray-800 mt-1">0</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-4">
                        <i class="fas fa-user-friends text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="metric-card bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Active Tickets</p>
                        <p id="activeTickets" class="text-3xl font-bold text-orange-600 mt-1">0</p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-4">
                        <i class="fas fa-ticket-alt text-orange-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="metric-card bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pending Assignment</p>
                        <p id="pendingTickets" class="text-3xl font-bold text-yellow-600 mt-1">0</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-4">
                        <i class="fas fa-hourglass-half text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="metric-card bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">SLA Compliance</p>
                        <p id="slaCompliance" class="text-3xl font-bold text-green-600 mt-1">0%</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-4">
                        <i class="fas fa-chart-line text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Performance Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-pie text-purple-600"></i> Ticket Status Distribution
                </h3>
                <canvas id="ticketStatusChart"></canvas>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-bar text-indigo-600"></i> Employee Workload
                </h3>
                <canvas id="employeeWorkloadChart"></canvas>
            </div>
        </div>

        <!-- Department Tickets Table -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-list text-purple-600"></i> Department Tickets
                </h2>
                <div class="flex space-x-2">
                    <button onclick="filterTickets('all')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-purple-600 text-white">
                        All
                    </button>
                    <button onclick="filterTickets('pending')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        Pending
                    </button>
                    <button onclick="filterTickets('sla_risk')" 
                        class="filter-btn px-4 py-2 text-sm font-semibold rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                        SLA At Risk
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Ticket</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Client</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Subject</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Priority</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Assigned To</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">SLA Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ticketsBody" class="divide-y divide-gray-200">
                        <!-- Tickets will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Team Performance Summary -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                <i class="fas fa-trophy text-yellow-500"></i> Team Performance
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Employee</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Role</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Active Tickets</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Resolved Today</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Avg Response Time</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">SLA Score</th>
                        </tr>
                    </thead>
                    <tbody id="teamPerformanceBody" class="divide-y divide-gray-200">
                        <!-- Team performance will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        let currentUser = null;
        let departmentTickets = [];
        let departmentStats = {};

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
            if (currentUser.user_type !== 'department_admin') {
                alert('Access denied. This dashboard is for department administrators only.');
                window.location.href = 'login-unified.php';
                return;
            }

            // Display department info
            const deptInfo = document.getElementById('deptInfo');
            deptInfo.querySelector('.text-sm').textContent = currentUser.name;
            deptInfo.querySelector('.text-xs').textContent = currentUser.department.name;

            document.getElementById('departmentName').textContent = 
                `Manage ${currentUser.department.name} - ${currentUser.department.code}`;

            // Load department data
            await loadDepartmentStats();
            await loadDepartmentTickets();
            loadTeamPerformance();
        }

        // Load department statistics
        async function loadDepartmentStats() {
            try {
                const data = await apiFetch('departments/stats', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        department_id: currentUser.department.id 
                    })
                });

                if (data.success) {
                    departmentStats = data;
                    updateStats();
                    initializeCharts();
                }
            } catch (error) {
                console.error('Error loading department stats:', error);
            }
        }

        // Load department tickets
        async function loadDepartmentTickets() {
            try {
                const data = await apiFetch('tickets/department-tickets', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        department_id: currentUser.department.id 
                    })
                });

                if (data.success) {
                    departmentTickets = data.tickets;
                    displayTickets(departmentTickets);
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
                            <p>No tickets in department</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tickets.forEach(ticket => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                
                // Calculate SLA status
                const slaStatus = calculateSLAStatus(ticket.resolution_due_at);

                tr.innerHTML = `
                    <td class="px-4 py-3">
                        <span class="font-semibold text-purple-600">${ticket.ticket_number}</span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">${ticket.client_name}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${ticket.subject}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${ticket.type}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            ${ticket.priority === 'critical' ? 'bg-red-100 text-red-700' :
                              ticket.priority === 'high' ? 'bg-orange-100 text-orange-700' :
                              ticket.priority === 'medium' ? 'bg-yellow-100 text-yellow-700' :
                              'bg-green-100 text-green-700'}">
                            ${ticket.priority.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        ${ticket.assigned_to || '<span class="text-yellow-600 font-semibold">Unassigned</span>'}
                    </td>
                    <td class="px-4 py-3">
                        <div class="${slaStatus.className}">
                            ${slaStatus.text}
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <button onclick="assignTicket(${ticket.id})" 
                            class="text-purple-600 hover:text-purple-800 font-semibold text-sm mr-2">
                            ${ticket.assigned_to ? 'Reassign' : 'Assign'}
                        </button>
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
            if (!dueDate) return { className: 'text-gray-500 text-sm', text: 'No SLA' };

            const now = new Date();
            const due = new Date(dueDate);
            const diff = due - now;
            const minutes = Math.floor(diff / 60000);

            if (minutes < 0) {
                return { 
                    className: 'text-red-600 font-bold text-sm', 
                    text: 'BREACHED' 
                };
            } else if (minutes < 60) {
                return { 
                    className: 'text-orange-600 font-bold text-sm', 
                    text: `${minutes}m left` 
                };
            } else {
                const hours = Math.floor(minutes / 60);
                return { 
                    className: 'text-green-600 font-semibold text-sm', 
                    text: `${hours}h ${minutes % 60}m` 
                };
            }
        }

        // Update stats
        function updateStats() {
            if (!departmentStats) return;
            
            // Update metric cards
            document.getElementById('totalEmployees').textContent = departmentStats.employees?.total || 0;
            document.getElementById('activeTickets').textContent = departmentStats.stats?.active_tickets || 0;
            document.getElementById('pendingTickets').textContent = departmentStats.stats?.pending_assignment || 0;
            document.getElementById('slaCompliance').textContent = (departmentStats.sla?.compliance_percentage || 0) + '%';
        }

        // Load team performance
        function loadTeamPerformance() {
            const tbody = document.getElementById('teamPerformanceBody');
            tbody.innerHTML = '';
            
            if (!departmentStats?.employees?.workload) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-users text-4xl mb-2"></i>
                            <p>No employee data available</p>
                        </td>
                    </tr>
                `;
                return;
            }

            const teamData = departmentStats.employees.workload;

            teamData.forEach(emp => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                
                // Format average response time
                const avgResponse = emp.avg_response_minutes 
                    ? `${Math.round(emp.avg_response_minutes)} min` 
                    : 'N/A';
                
                // Calculate SLA score (simplified: based on response time)
                let slaScore = 95; // Default
                if (emp.avg_response_minutes) {
                    if (emp.avg_response_minutes < 10) slaScore = 98;
                    else if (emp.avg_response_minutes < 15) slaScore = 95;
                    else if (emp.avg_response_minutes < 20) slaScore = 88;
                    else slaScore = 75;
                }
                
                tr.innerHTML = `
                    <td class="px-4 py-3 font-semibold text-gray-800">${emp.name}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${emp.role || 'Agent'}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${emp.active_tickets || 0}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${emp.resolved_today || 0}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${avgResponse}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            ${slaScore >= 95 ? 'bg-green-100 text-green-700' :
                              slaScore >= 85 ? 'bg-yellow-100 text-yellow-700' :
                              'bg-red-100 text-red-700'}">
                            ${slaScore}%
                        </span>
                    </td>
                `;
                
                tbody.appendChild(tr);
            });
        }

        // Initialize charts
        function initializeCharts() {
            if (!departmentStats) return;
            
            // Ticket Status Chart
            const statusCtx = document.getElementById('ticketStatusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Open', 'In Progress', 'Pending', 'Resolved'],
                    datasets: [{
                        data: [
                            departmentStats.stats?.open || 0, 
                            departmentStats.stats?.in_progress || 0, 
                            departmentStats.stats?.pending || 0, 
                            departmentStats.stats?.resolved || 0
                        ],
                        backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Employee Workload Chart
            const workloadData = departmentStats.employees?.workload || [];
            const employeeLabels = workloadData.map(emp => {
                const names = emp.name.split(' ');
                return names[0] + ' ' + (names[1] ? names[1][0] + '.' : '');
            });
            const activeTicketsData = workloadData.map(emp => emp.active_tickets || 0);
            
            const workloadCtx = document.getElementById('employeeWorkloadChart').getContext('2d');
            new Chart(workloadCtx, {
                type: 'bar',
                data: {
                    labels: employeeLabels.length > 0 ? employeeLabels : ['No data'],
                    datasets: [{
                        label: 'Active Tickets',
                        data: activeTicketsData.length > 0 ? activeTicketsData : [0],
                        backgroundColor: '#8b5cf6'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    }
                }
            });
        }

        // Filter tickets
        function filterTickets(filter) {
            let filtered = departmentTickets;
            
            if (filter === 'pending') {
                filtered = departmentTickets.filter(t => t.assigned_to === null);
            } else if (filter === 'sla_risk') {
                filtered = departmentTickets.filter(t => {
                    if (!t.resolution_due_at) return false;
                    const minutes = Math.floor((new Date(t.resolution_due_at) - new Date()) / 60000);
                    return minutes < 120 && minutes > 0;
                });
            }

            displayTickets(filtered);

            // Update button styles
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-purple-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            event.target.classList.remove('bg-gray-200', 'text-gray-700');
            event.target.classList.add('bg-purple-600', 'text-white');
        }

        // Assign ticket
        function assignTicket(ticketId) {
            // In production, this would show a modal with employee list
            alert('Ticket assignment feature - would show employee selection modal');
        }

        // View ticket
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
    </script>
    <script src="js/config.js"></script>
</body>
</html>
