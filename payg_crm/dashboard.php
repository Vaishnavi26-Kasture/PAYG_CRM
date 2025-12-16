<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - PayG SuperChat CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-10 h-10 rounded-full flex items-center justify-center">
                        <i class="fas fa-headset text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">PayG SuperChat CRM</h1>
                        <p class="text-xs text-gray-600">Agent Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Agent Status -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600">Status:</span>
                        <select id="agentStatus" class="text-sm border rounded-lg px-3 py-1 focus:ring-2 focus:ring-purple-600">
                            <option value="online" selected>🟢 Online</option>
                            <option value="busy">🟡 Busy</option>
                            <option value="away">🟠 Away</option>
                            <option value="offline">⚫ Offline</option>
                        </select>
                    </div>
                    
                    <!-- Notifications -->
                    <button onclick="window.location.href='/notifications.php'" class="relative p-2 text-gray-600 hover:text-gray-800">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                    </button>
                    
                    <!-- User Menu -->
                    <div class="flex items-center space-x-2 border-l pl-4">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-800" id="agentName">Admin User</p>
                            <p class="text-xs text-gray-600" id="agentTeam">Sales Team</p>
                        </div>
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                    </div>
                    
                    <!-- Logout -->
                    <button onclick="logout()" class="text-sm text-red-600 hover:text-red-700 px-3 py-1 border border-red-600 rounded-lg hover:bg-red-50">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl p-6 mb-6 shadow-lg">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Welcome back, <span id="welcomeName">Admin</span>! 👋</h2>
                    <p class="opacity-90">Here's your dashboard overview for today</p>
                </div>
                <div class="text-right">
                    <p class="text-sm opacity-75">Current Time</p>
                    <p class="text-xl font-semibold" id="currentTime">--:--</p>
                    <p class="text-sm opacity-75" id="currentDate">Loading...</p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <!-- Stat 1 -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Open Tickets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">24</p>
                        <p class="text-xs text-green-600 mt-1">
                            <i class="fas fa-arrow-down"></i> 12% from yesterday
                        </p>
                    </div>
                    <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Active Chats</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">8</p>
                        <p class="text-xs text-green-600 mt-1">
                            <i class="fas fa-arrow-up"></i> 5% from yesterday
                        </p>
                    </div>
                    <div class="bg-green-100 rounded-full w-12 h-12 flex items-center justify-center">
                        <i class="fas fa-comments text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pending Calls</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">3</p>
                        <p class="text-xs text-yellow-600 mt-1">
                            <i class="fas fa-minus"></i> No change
                        </p>
                    </div>
                    <div class="bg-yellow-100 rounded-full w-12 h-12 flex items-center justify-center">
                        <i class="fas fa-phone text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Resolved Today</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">15</p>
                        <p class="text-xs text-green-600 mt-1">
                            <i class="fas fa-arrow-up"></i> 20% from yesterday
                        </p>
                    </div>
                    <div class="bg-purple-100 rounded-full w-12 h-12 flex items-center justify-center">
                        <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Recent Tickets -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Recent Tickets</h3>
                    <a href="#" class="text-sm text-purple-600 hover:text-purple-700 font-medium">View All →</a>
                </div>
                <div class="space-y-3">
                    <!-- Ticket 1 -->
                    <div class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-start space-x-3">
                                <div class="bg-blue-100 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Payment not reflected</p>
                                    <p class="text-sm text-gray-600">Customer: Rahul Verma</p>
                                    <p class="text-xs text-gray-500 mt-1">TKT-2025-0001 • 10 minutes ago</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full font-medium">Critical</span>
                        </div>
                        <div class="flex items-center space-x-2 text-xs text-gray-600">
                            <span class="flex items-center"><i class="fas fa-phone mr-1"></i>Call</span>
                            <span>•</span>
                            <span class="flex items-center"><i class="fas fa-clock mr-1"></i>SLA: 45 mins</span>
                        </div>
                    </div>

                    <!-- Ticket 2 -->
                    <div class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-start space-x-3">
                                <div class="bg-green-100 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">API integration error</p>
                                    <p class="text-sm text-gray-600">Customer: Sita Reddy</p>
                                    <p class="text-xs text-gray-500 mt-1">TKT-2025-0002 • 25 minutes ago</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full font-medium">High</span>
                        </div>
                        <div class="flex items-center space-x-2 text-xs text-gray-600">
                            <span class="flex items-center"><i class="fas fa-comments mr-1"></i>Chat</span>
                            <span>•</span>
                            <span class="flex items-center"><i class="fas fa-clock mr-1"></i>SLA: 2 hours</span>
                        </div>
                    </div>

                    <!-- Ticket 3 -->
                    <div class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-start space-x-3">
                                <div class="bg-purple-100 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Pricing inquiry</p>
                                    <p class="text-sm text-gray-600">Customer: Arjun Nair</p>
                                    <p class="text-xs text-gray-500 mt-1">TKT-2025-0003 • 1 hour ago</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-medium">Medium</span>
                        </div>
                        <div class="flex items-center space-x-2 text-xs text-gray-600">
                            <span class="flex items-center"><i class="fas fa-envelope mr-1"></i>Email</span>
                            <span>•</span>
                            <span class="flex items-center"><i class="fas fa-clock mr-1"></i>SLA: 4 hours</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Team Activity -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <button onclick="window.location.href='./new-ticket.php'" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                            <i class="fas fa-plus mr-2"></i>New Ticket
                        </button>
                        <button onclick="window.location.href='./search-customer.php'" class="w-full bg-blue-50 text-blue-700 py-3 rounded-lg font-semibold hover:bg-blue-100 transition">
                            <i class="fas fa-search mr-2"></i>Search Customer
                        </button>
                        <button onclick="window.location.href='./knowledge-base.php'" class="w-full bg-green-50 text-green-700 py-3 rounded-lg font-semibold hover:bg-green-100 transition">
                            <i class="fas fa-book mr-2"></i>Knowledge Base
                        </button>
                        <button onclick="window.location.href='./reports.php'" class="w-full bg-yellow-50 text-yellow-700 py-3 rounded-lg font-semibold hover:bg-yellow-100 transition">
                            <i class="fas fa-chart-bar mr-2"></i>View Reports
                        </button>
                        <button onclick="window.location.href='./whatsapp-chat.php'" class="w-full bg-emerald-50 text-emerald-700 py-3 rounded-lg font-semibold hover:bg-emerald-100 transition">
                            <i class="fab fa-whatsapp mr-2"></i>WhatsApp Chat
                        </button>
                    </div>
                </div>

                <!-- Team Activity -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Team Activity</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-sm text-gray-700">Rajesh Kumar</span>
                            </div>
                            <span class="text-xs text-gray-500">5 tickets</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span class="text-sm text-gray-700">Priya Sharma</span>
                            </div>
                            <span class="text-xs text-gray-500">3 tickets</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                <span class="text-sm text-gray-700">Amit Patel</span>
                            </div>
                            <span class="text-xs text-gray-500">Busy</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <span class="text-sm text-gray-700">Neha Singh</span>
                            </div>
                            <span class="text-xs text-gray-500">Away</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Tickets by Channel -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Tickets by Channel</h3>
                <canvas id="channelChart"></canvas>
            </div>

            <!-- Performance Metrics -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">This Week Performance</h3>
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- PayG AI Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        // Load agent info from localStorage
        window.addEventListener('load', function() {
            const agent = localStorage.getItem('agent');
            if (agent) {
                try {
                    const agentData = JSON.parse(agent);
                    document.getElementById('agentName').textContent = agentData.name || 'Agent';
                    document.getElementById('welcomeName').textContent = agentData.name.split(' ')[0] || 'Agent';
                    document.getElementById('agentTeam').textContent = agentData.team_name || 'Team';
                } catch (e) {
                    console.error('Error parsing agent data:', e);
                }
            }
        });

        // Update time
        function updateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit'
            });
            document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', { 
                weekday: 'short', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }
        updateTime();
        setInterval(updateTime, 60000);

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('agent');
                window.location.href = '/login.php';
            }
        }

        // Channel Chart
        const channelCtx = document.getElementById('channelChart').getContext('2d');
        new Chart(channelCtx, {
            type: 'doughnut',
            data: {
                labels: ['Chat', 'Email', 'Phone', 'WhatsApp'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: ['#667eea', '#10b981', '#f59e0b', '#25D366'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Performance Chart
        const perfCtx = document.getElementById('performanceChart').getContext('2d');
        new Chart(perfCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Tickets Resolved',
                    data: [12, 19, 15, 25, 22, 18, 15],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 5
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
