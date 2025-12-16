<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLA Policy Management - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock"></i>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">SLA Policy Management</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button onclick="window.location.href='dashboard-employee.php'" class="text-gray-600 hover:text-indigo-600">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Settings Navigation -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex space-x-4">
                <button onclick="window.location.href='settings-departments.php'" 
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
                    <i class="fas fa-building mr-2"></i>Departments
                </button>
                <button onclick="window.location.href='settings-sla.php'" 
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold">
                    <i class="fas fa-clock mr-2"></i>SLA Policies
                </button>
                <button onclick="window.location.href='settings-escalation.php'" 
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
                    <i class="fas fa-arrow-up mr-2"></i>Escalation Rules
                </button>
                <button onclick="window.location.href='settings-users.php'" 
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
                    <i class="fas fa-users mr-2"></i>User Management
                </button>
            </div>
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <div class="flex">
                <i class="fas fa-info-circle text-blue-500 text-xl mr-3 mt-0.5"></i>
                <div>
                    <p class="text-sm text-blue-800 font-semibold">SLA Policy Structure</p>
                    <p class="text-sm text-blue-700 mt-1">
                        SLA Policy = <strong>Department</strong> × <strong>Ticket Type</strong> × <strong>Priority</strong>
                    </p>
                    <p class="text-xs text-blue-600 mt-1">
                        Each unique combination defines response time, resolution time, and escalation settings.
                    </p>
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-clock text-blue-600"></i> SLA Policies
                </h1>
                <p class="text-gray-600 mt-1">Configure Service Level Agreements for different ticket types</p>
            </div>
            <button onclick="openAddSLAModal()" 
                class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                <i class="fas fa-plus mr-2"></i>Add SLA Policy
            </button>
        </div>

        <!-- SLA Policies Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Policy Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Department</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Ticket Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Response Time</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Resolution Time</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Escalation</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="slaTableBody" class="divide-y divide-gray-200">
                        <!-- SLA policies will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit SLA Modal -->
    <div id="slaModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full mx-4 p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <span id="modalTitle">Add SLA Policy</span>
                </h3>
                <button onclick="closeSLAModal()" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="slaForm" onsubmit="saveSLA(event)">
                <input type="hidden" id="slaId" value="">
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Policy Name *</label>
                    <input type="text" id="slaName" required 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., Sales - Product Inquiry - Critical">
                </div>

                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Department *</label>
                        <select id="slaDepartment" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select...</option>
                            <option value="1">Sales Department</option>
                            <option value="2">Customer Service</option>
                            <option value="3">Technical Support</option>
                            <option value="4">Accounts & Billing</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ticket Type *</label>
                        <select id="slaTicketType" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select...</option>
                            <option value="1">Product Inquiry</option>
                            <option value="2">Technical Issue</option>
                            <option value="3">Refund Request</option>
                            <option value="4">Complaint</option>
                            <option value="5">Account Setup</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Priority *</label>
                        <select id="slaPriority" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div class="border-t pt-4 mb-4">
                    <h4 class="text-lg font-bold text-gray-800 mb-3">Response Time SLA</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Response Time (minutes) *</label>
                            <input type="number" id="slaResponseTime" required min="1"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g., 15">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Count Business Hours Only?</label>
                            <select id="slaResponseBusinessHours" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Yes (Business Hours)</option>
                                <option value="0">No (24/7)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t pt-4 mb-4">
                    <h4 class="text-lg font-bold text-gray-800 mb-3">Resolution Time SLA</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Resolution Time (minutes) *</label>
                            <input type="number" id="slaResolutionTime" required min="1"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g., 60">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Count Business Hours Only?</label>
                            <select id="slaResolutionBusinessHours" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Yes (Business Hours)</option>
                                <option value="0">No (24/7)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t pt-4 mb-6">
                    <h4 class="text-lg font-bold text-gray-800 mb-3">Escalation Settings</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Enable Escalation?</label>
                            <select id="slaEnableEscalation" onchange="toggleEscalationTime()"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div id="escalationTimeContainer">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Escalation Time (minutes)</label>
                            <input type="number" id="slaEscalationTime" min="1"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g., 30">
                        </div>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:opacity-90">
                        <i class="fas fa-save mr-2"></i>Save SLA Policy
                    </button>
                    <button type="button" onclick="closeSLAModal()"
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentUser = null;
        let slaPolicies = [];

        // Initialize
        async function init() {
            const userData = localStorage.getItem('user');
            if (!userData) {
                window.location.href = 'login-unified.php';
                return;
            }

            currentUser = JSON.parse(userData);
            
            // Check admin permission
            if (currentUser.user_type !== 'employee' || currentUser.employee.role !== 'admin') {
                alert('Access denied. Admin privileges required.');
                window.location.href = 'dashboard-employee.php';
                return;
            }

            await loadSLAPolicies();
        }

        // Load SLA policies
        async function loadSLAPolicies() {
            try {
                const data = await apiFetch('sla-policies');
                
                if (data.success) {
                    slaPolicies = data.policies;
                    displaySLAPolicies();
                }
            } catch (error) {
                console.error('Error loading SLA policies:', error);
            }
        }

        // Display SLA policies
        function displaySLAPolicies() {
            const tbody = document.getElementById('slaTableBody');
            tbody.innerHTML = '';

            slaPolicies.forEach(sla => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-gray-50';
                
                tr.innerHTML = `
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-800">${sla.name}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">${sla.department}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">${sla.ticket_type}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            ${sla.priority === 'critical' ? 'bg-red-100 text-red-700' :
                              sla.priority === 'high' ? 'bg-orange-100 text-orange-700' :
                              sla.priority === 'medium' ? 'bg-yellow-100 text-yellow-700' :
                              'bg-green-100 text-green-700'}">
                            ${sla.priority.toUpperCase()}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <div class="font-semibold text-gray-800">${sla.response_time_minutes} min</div>
                            <div class="text-xs text-gray-500">${sla.response_time_business_hours ? 'Business Hrs' : '24/7'}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <div class="font-semibold text-gray-800">${sla.resolution_time_minutes} min</div>
                            <div class="text-xs text-gray-500">${sla.resolution_time_business_hours ? 'Business Hrs' : '24/7'}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        ${sla.enable_escalation ? 
                            `<span class="text-green-600 font-semibold"><i class="fas fa-check-circle"></i> Enabled</span>` :
                            `<span class="text-gray-400"><i class="fas fa-times-circle"></i> Disabled</span>`}
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="editSLA(${sla.id})" 
                            class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteSLA(${sla.id})" 
                            class="text-red-600 hover:text-red-800 font-semibold text-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </td>
                `;

                tbody.appendChild(tr);
            });

            if (slaPolicies.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3"></i>
                            <p>No SLA policies configured yet</p>
                            <button onclick="openAddSLAModal()" 
                                class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                Add Your First SLA Policy
                            </button>
                        </td>
                    </tr>
                `;
            }
        }

        // Modal functions
        function openAddSLAModal() {
            document.getElementById('modalTitle').textContent = 'Add SLA Policy';
            document.getElementById('slaForm').reset();
            document.getElementById('slaId').value = '';
            document.getElementById('slaModal').classList.remove('hidden');
        }

        function closeSLAModal() {
            document.getElementById('slaModal').classList.add('hidden');
        }

        function toggleEscalationTime() {
            const enabled = document.getElementById('slaEnableEscalation').value === '1';
            document.getElementById('escalationTimeContainer').style.display = enabled ? 'block' : 'none';
        }

        function editSLA(id) {
            const sla = slaPolicies.find(s => s.id === id);
            if (!sla) return;

            document.getElementById('modalTitle').textContent = 'Edit SLA Policy';
            document.getElementById('slaId').value = sla.id;
            document.getElementById('slaName').value = sla.name;
            document.getElementById('slaModal').classList.remove('hidden');
        }

        async function saveSLA(event) {
            event.preventDefault();

            const slaData = {
                id: document.getElementById('slaId').value,
                name: document.getElementById('slaName').value,
                department_id: document.getElementById('slaDepartment').value,
                ticket_type_id: document.getElementById('slaTicketType').value,
                priority: document.getElementById('slaPriority').value,
                response_time_minutes: document.getElementById('slaResponseTime').value,
                response_time_business_hours: document.getElementById('slaResponseBusinessHours').value,
                resolution_time_minutes: document.getElementById('slaResolutionTime').value,
                resolution_time_business_hours: document.getElementById('slaResolutionBusinessHours').value,
                enable_escalation: document.getElementById('slaEnableEscalation').value,
                escalation_time_minutes: document.getElementById('slaEscalationTime').value || null
            };

            // In production, this would POST to API
            alert('SLA Policy saved! (In production, this would save to database)');
            closeSLAModal();
            await loadSLAPolicies();
        }

        async function deleteSLA(id) {
            if (confirm('Are you sure you want to delete this SLA policy? This cannot be undone.')) {
                alert('SLA Policy deleted! (In production, this would delete from database)');
                await loadSLAPolicies();
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', init);
    </script>
    <script src="js/config.js"></script>
</body>
</html>
