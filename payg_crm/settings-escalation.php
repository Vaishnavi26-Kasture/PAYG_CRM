<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escalation Rules - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="bg-gradient-to-r from-red-600 to-orange-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">Escalation Rules</span>
                </div>
                <button onclick="window.location.href='dashboard-employee.php'" class="text-gray-600 hover:text-indigo-600">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </button>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex space-x-4">
                <button onclick="window.location.href='settings-departments.php'" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300"><i class="fas fa-building mr-2"></i>Departments</button>
                <button onclick="window.location.href='settings-sla.php'" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300"><i class="fas fa-clock mr-2"></i>SLA Policies</button>
                <button onclick="window.location.href='settings-escalation.php'" class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold"><i class="fas fa-arrow-up mr-2"></i>Escalation Rules</button>
                <button onclick="window.location.href='settings-users.php'" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300"><i class="fas fa-users mr-2"></i>User Management</button>
            </div>
        </div>

        <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-6">
            <p class="text-sm text-orange-800"><strong>Escalation Levels:</strong> Level 0 (Agent) → Level 1 (Supervisor) → Level 2 (Manager) → Level 3 (Dept Head)</p>
            <p class="text-xs text-orange-700 mt-1"><strong>Triggers:</strong> SLA Breach, No Response, Client Complaint, Manual</p>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900"><i class="fas fa-arrow-up text-red-600"></i> Escalation Rules</h1>
            <button onclick="openAddRuleModal()" class="bg-gradient-to-r from-red-600 to-orange-600 text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                <i class="fas fa-plus mr-2"></i>Add Escalation Rule
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Rule Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Trigger Type</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Trigger Time</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Escalation Level</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Escalate To</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="rulesTableBody" class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>

    <div id="ruleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Add Escalation Rule</h3>
                <button onclick="closeRuleModal()" class="text-gray-600 hover:text-gray-800"><i class="fas fa-times text-2xl"></i></button>
            </div>
            <form id="ruleForm" onsubmit="saveRule(event)">
                <input type="hidden" id="ruleId" value="">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Name *</label>
                    <input type="text" id="ruleName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Department *</label>
                        <select id="ruleDepartment" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option value="1">Sales Department</option>
                            <option value="2">Customer Service</option>
                            <option value="3">Technical Support</option>
                            <option value="4">Accounts & Billing</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Trigger Type *</label>
                        <select id="ruleTriggerType" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option value="sla_breach">SLA Breach</option>
                            <option value="no_response">No Response</option>
                            <option value="client_complaint">Client Complaint</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Trigger Time (minutes)</label>
                        <input type="number" id="ruleTriggerTime" min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Escalation Level *</label>
                        <select id="ruleLevel" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option value="1">Level 1 (Supervisor)</option>
                            <option value="2">Level 2 (Manager)</option>
                            <option value="3">Level 3 (Dept Head)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Escalate To Role *</label>
                    <select id="ruleEscalateToRole" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                        <option value="supervisor">Supervisor</option>
                        <option value="manager">Manager</option>
                        <option value="department_head">Department Head</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex space-x-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-red-600 to-orange-600 text-white font-bold py-3 px-6 rounded-lg hover:opacity-90">
                        <i class="fas fa-save mr-2"></i>Save Rule
                    </button>
                    <button type="button" onclick="closeRuleModal()" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let escalationRules = [];
        async function init() {
            const userData = localStorage.getItem('user');
            if (!userData || JSON.parse(userData).user_type !== 'employee' || JSON.parse(userData).employee.role !== 'admin') {
                window.location.href = 'login-unified.php';
                return;
            }
            await loadRules();
        }
        async function loadRules() {
            const data = await apiFetch('escalation-rules');
            if (data.success) {
                escalationRules = data.rules;
                displayRules();
            }
        }
        function displayRules() {
            const tbody = document.getElementById('rulesTableBody');
            tbody.innerHTML = escalationRules.map(rule => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4"><span class="font-semibold text-gray-800">${rule.name}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-700">${rule.department}</td>
                    <td class="px-6 py-4"><span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">${rule.trigger_type.replace('_', ' ').toUpperCase()}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-700">${rule.trigger_time_minutes || '-'} min</td>
                    <td class="px-6 py-4"><span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Level ${rule.escalation_level}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-700">${rule.escalate_to_role.replace('_', ' ')}</td>
                    <td class="px-6 py-4">
                        <button onclick="alert('Edit rule')" class="text-red-600 hover:text-red-800 font-semibold text-sm"><i class="fas fa-edit"></i> Edit</button>
                    </td>
                </tr>
            `).join('');
            if (escalationRules.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-12 text-center text-gray-500"><p>No escalation rules configured</p></td></tr>';
            }
        }
        function openAddRuleModal() { document.getElementById('ruleModal').classList.remove('hidden'); }
        function closeRuleModal() { document.getElementById('ruleModal').classList.add('hidden'); }
        async function saveRule(event) {
            event.preventDefault();
            alert('Escalation rule saved!');
            closeRuleModal();
            await loadRules();
        }
        document.addEventListener('DOMContentLoaded', init);
    </script>
    <script src="js/config.js"></script>
</body>
</html>
