<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .metric-card {
            transition: all 0.3s ease;
        }
        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="./dashboard.php" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-indigo-600"></i>
                        <span class="text-gray-700 font-semibold">Back to Dashboard</span>
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <button onclick="exportReport()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-download mr-2"></i>Export Report
                    </button>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                        <span id="agentName" class="text-gray-700 font-medium">Agent</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-chart-line text-indigo-600 mr-3"></i>
                Reports & Analytics
            </h1>
            <p class="text-gray-600">Performance metrics and insights</p>
        </div>

        <!-- Date Range Selector -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex flex-wrap items-center gap-4">
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar-alt text-gray-600"></i>
                <span class="font-semibold text-gray-700">Date Range:</span>
            </div>
            <button onclick="setDateRange('today')" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-indigo-50 hover:border-indigo-500">
                Today
            </button>
            <button onclick="setDateRange('week')" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-indigo-50 hover:border-indigo-500">
                This Week
            </button>
            <button onclick="setDateRange('month')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                This Month
            </button>
            <button onclick="setDateRange('quarter')" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-indigo-50 hover:border-indigo-500">
                This Quarter
            </button>
            <div class="flex items-center space-x-2">
                <input type="date" id="startDate" class="px-3 py-2 border border-gray-300 rounded-lg">
                <span>to</span>
                <input type="date" id="endDate" class="px-3 py-2 border border-gray-300 rounded-lg">
                <button onclick="applyCustomRange()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Apply
                </button>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="metric-card bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">Total Tickets</p>
                        <h3 class="text-4xl font-bold">1,248</h3>
                    </div>
                    <i class="fas fa-ticket-alt text-3xl text-blue-200"></i>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>12% from last month</span>
                </div>
            </div>

            <div class="metric-card bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-green-100 text-sm mb-1">Resolved</p>
                        <h3 class="text-4xl font-bold">1,089</h3>
                    </div>
                    <i class="fas fa-check-circle text-3xl text-green-200"></i>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>87% resolution rate</span>
                </div>
            </div>

            <div class="metric-card bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-orange-100 text-sm mb-1">Avg. Response Time</p>
                        <h3 class="text-4xl font-bold">1.8h</h3>
                    </div>
                    <i class="fas fa-clock text-3xl text-orange-200"></i>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fas fa-arrow-down mr-1"></i>
                    <span>15% faster than target</span>
                </div>
            </div>

            <div class="metric-card bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">Customer Satisfaction</p>
                        <h3 class="text-4xl font-bold">4.8</h3>
                    </div>
                    <i class="fas fa-star text-3xl text-purple-200"></i>
                </div>
                <div class="flex items-center text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>96% satisfaction rate</span>
                </div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Tickets by Channel -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Tickets by Channel</h3>
                <canvas id="channelChart"></canvas>
            </div>

            <!-- Tickets by Status -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Tickets by Status</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Daily Ticket Trend -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Daily Ticket Trend</h3>
                <canvas id="trendChart"></canvas>
            </div>

            <!-- Team Performance -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Team Performance</h3>
                <canvas id="teamChart"></canvas>
            </div>
        </div>

        <!-- SLA Compliance -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-clock text-indigo-600 mr-2"></i>
                SLA Compliance
            </h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 font-semibold">Response Time SLA</span>
                        <span class="text-green-600 font-bold">94%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full" style="width: 94%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 font-semibold">Resolution Time SLA</span>
                        <span class="text-green-600 font-bold">89%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full" style="width: 89%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700 font-semibold">First Contact Resolution</span>
                        <span class="text-yellow-600 font-bold">76%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-yellow-500 h-3 rounded-full" style="width: 76%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agent Performance Table -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-users text-indigo-600 mr-2"></i>
                Agent Performance
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Agent</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Team</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Tickets</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Resolved</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Avg. Response</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">CSAT</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                        SW
                                    </div>
                                    <span class="font-semibold text-gray-800">Sarah Williams</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">Sales</td>
                            <td class="px-4 py-3 text-center font-semibold">142</td>
                            <td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">128 (90%)</span></td>
                            <td class="px-4 py-3 text-center">1.2h</td>
                            <td class="px-4 py-3 text-center"><span class="text-yellow-500">⭐ 4.9</span></td>
                            <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">🟢 Online</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold">
                                        MJ
                                    </div>
                                    <span class="font-semibold text-gray-800">Mike Johnson</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">Service</td>
                            <td class="px-4 py-3 text-center font-semibold">187</td>
                            <td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">165 (88%)</span></td>
                            <td class="px-4 py-3 text-center">1.5h</td>
                            <td class="px-4 py-3 text-center"><span class="text-yellow-500">⭐ 4.7</span></td>
                            <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">🟡 Busy</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold">
                                        RS
                                    </div>
                                    <span class="font-semibold text-gray-800">Raj Sharma</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">Technical</td>
                            <td class="px-4 py-3 text-center font-semibold">124</td>
                            <td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">109 (88%)</span></td>
                            <td class="px-4 py-3 text-center">2.1h</td>
                            <td class="px-4 py-3 text-center"><span class="text-yellow-500">⭐ 4.8</span></td>
                            <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">🟢 Online</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center text-white font-bold">
                                        PP
                                    </div>
                                    <span class="font-semibold text-gray-800">Priya Patel</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">Accounts</td>
                            <td class="px-4 py-3 text-center font-semibold">98</td>
                            <td class="px-4 py-3 text-center"><span class="text-green-600 font-semibold">91 (93%)</span></td>
                            <td class="px-4 py-3 text-center">1.0h</td>
                            <td class="px-4 py-3 text-center"><span class="text-yellow-500">⭐ 4.9</span></td>
                            <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">🟢 Online</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Priority Distribution -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="fas fa-exclamation-triangle text-indigo-600 mr-2"></i>
                Tickets by Priority
            </h3>
            <div class="grid grid-cols-4 gap-4">
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <i class="fas fa-circle text-red-600 mb-2"></i>
                    <div class="text-3xl font-bold text-red-600">15</div>
                    <div class="text-sm text-gray-600">Critical</div>
                </div>
                <div class="text-center p-4 bg-orange-50 rounded-lg">
                    <i class="fas fa-circle text-orange-600 mb-2"></i>
                    <div class="text-3xl font-bold text-orange-600">48</div>
                    <div class="text-sm text-gray-600">High</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <i class="fas fa-circle text-yellow-600 mb-2"></i>
                    <div class="text-3xl font-bold text-yellow-600">89</div>
                    <div class="text-sm text-gray-600">Medium</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <i class="fas fa-circle text-green-600 mb-2"></i>
                    <div class="text-3xl font-bold text-green-600">97</div>
                    <div class="text-sm text-gray-600">Low</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        // Load agent info
        const agentData = JSON.parse(localStorage.getItem('agent') || '{"name":"Agent"}');
        document.getElementById('agentName').textContent = agentData.name;

        // Initialize Charts
        window.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
        });

        function initializeCharts() {
            // Channel Distribution Chart
            const channelCtx = document.getElementById('channelChart').getContext('2d');
            new Chart(channelCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Chat', 'Email', 'Phone', 'WhatsApp'],
                    datasets: [{
                        data: [425, 312, 285, 226],
                        backgroundColor: ['#667eea', '#10b981', '#f59e0b', '#25D366'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Status Distribution Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: ['Open', 'In Progress', 'Pending', 'Resolved', 'Closed'],
                    datasets: [{
                        data: [159, 248, 187, 524, 130],
                        backgroundColor: ['#3b82f6', '#f59e0b', '#ef4444', '#10b981', '#6b7280'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // Daily Trend Chart
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [
                        {
                            label: 'Created',
                            data: [45, 52, 48, 61, 55, 38, 42],
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Resolved',
                            data: [38, 45, 42, 53, 48, 35, 39],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

            // Team Performance Chart
            const teamCtx = document.getElementById('teamChart').getContext('2d');
            new Chart(teamCtx, {
                type: 'bar',
                data: {
                    labels: ['Sales', 'Service', 'Technical', 'Accounts'],
                    datasets: [
                        {
                            label: 'Tickets Handled',
                            data: [342, 487, 324, 295],
                            backgroundColor: '#667eea'
                        },
                        {
                            label: 'Resolved',
                            data: [312, 428, 289, 267],
                            backgroundColor: '#10b981'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        function setDateRange(range) {
            // Remove active class from all buttons
            document.querySelectorAll('button').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('border-gray-300');
            });
            
            // Add active class to clicked button
            event.target.classList.add('bg-indigo-600', 'text-white');
            event.target.classList.remove('border-gray-300');
            
            // Load data for selected range
            console.log(`Loading data for: ${range}`);
            // Would fetch data from API
        }

        function applyCustomRange() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }
            
            console.log(`Custom range: ${startDate} to ${endDate}`);
            // Would fetch data from API
        }

        function exportReport() {
            alert('Exporting report as PDF...');
            // Would generate and download PDF report
        }
    </script>
</body>
</html>
