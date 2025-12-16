<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Management - PayG CRM</title>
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
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">Department Management</span>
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
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold">
                    <i class="fas fa-building mr-2"></i>Departments
                </button>
                <button onclick="window.location.href='settings-sla.php'" 
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300">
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

        <!-- Page Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-building text-indigo-600"></i> Departments
                </h1>
                <p class="text-gray-600 mt-1">Manage organizational departments and assign employees</p>
            </div>
            <button onclick="openAddDepartmentModal()" 
                class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                <i class="fas fa-plus mr-2"></i>Add Department
            </button>
        </div>

        <!-- Departments List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="departmentsContainer">
            <!-- Departments will be loaded here -->
        </div>
    </div>

    <!-- Add/Edit Department Modal -->
    <div id="departmentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 p-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    <span id="modalTitle">Add Department</span>
                </h3>
                <button onclick="closeDepartmentModal()" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="departmentForm" onsubmit="saveDepartment(event)">
                <input type="hidden" id="deptId" value="">
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Department Name *</label>
                        <input type="text" id="deptName" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="e.g., Sales Department">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Department Code *</label>
                        <input type="text" id="deptCode" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="e.g., SALES">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea id="deptDescription" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Describe the department's responsibilities..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                        <input type="email" id="deptEmail" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="dept@payg.in">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                        <input type="text" id="deptPhone" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="+91-XXXXXXXXXX">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Department Head</label>
                    <select id="deptHead" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select department head...</option>
                        <option value="1">System Administrator</option>
                        <option value="5">Sarah Williams</option>
                        <option value="6">Mike Johnson</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Timezone</label>
                    <select id="deptTimezone" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                        <option value="America/New_York">America/New_York (EST)</option>
                        <option value="Europe/London">Europe/London (GMT)</option>
                        <option value="Asia/Dubai">Asia/Dubai (GST)</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Working Hours</label>
                    <div class="space-y-2 bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="workMonday" checked class="w-4 h-4">
                            <label class="w-24">Monday</label>
                            <input type="time" id="monStart" value="09:00" class="px-3 py-2 border rounded">
                            <span>to</span>
                            <input type="time" id="monEnd" value="18:00" class="px-3 py-2 border rounded">
                        </div>
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="workTuesday" checked class="w-4 h-4">
                            <label class="w-24">Tuesday</label>
                            <input type="time" id="tueStart" value="09:00" class="px-3 py-2 border rounded">
                            <span>to</span>
                            <input type="time" id="tueEnd" value="18:00" class="px-3 py-2 border rounded">
                        </div>
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="workWednesday" checked class="w-4 h-4">
                            <label class="w-24">Wednesday</label>
                            <input type="time" id="wedStart" value="09:00" class="px-3 py-2 border rounded">
                            <span>to</span>
                            <input type="time" id="wedEnd" value="18:00" class="px-3 py-2 border rounded">
                        </div>
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="workThursday" checked class="w-4 h-4">
                            <label class="w-24">Thursday</label>
                            <input type="time" id="thuStart" value="09:00" class="px-3 py-2 border rounded">
                            <span>to</span>
                            <input type="time" id="thuEnd" value="18:00" class="px-3 py-2 border rounded">
                        </div>
                        <div class="flex items-center space-x-4">
                            <input type="checkbox" id="workFriday" checked class="w-4 h-4">
                            <label class="w-24">Friday</label>
                            <input type="time" id="friStart" value="09:00" class="px-3 py-2 border rounded">
                            <span>to</span>
                            <input type="time" id="friEnd" value="18:00" class="px-3 py-2 border rounded">
                        </div>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-6 rounded-lg hover:opacity-90">
                        <i class="fas fa-save mr-2"></i>Save Department
                    </button>
                    <button type="button" onclick="closeDepartmentModal()"
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentUser = null;
        let departments = [];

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

            await loadDepartments();
        }

        // Load departments
        async function loadDepartments() {
            try {
                const data = await apiFetch('departments');
                
                if (data.success) {
                    departments = data.departments;
                    displayDepartments();
                }
            } catch (error) {
                console.error('Error loading departments:', error);
            }
        }

        // Display departments
        function displayDepartments() {
            const container = document.getElementById('departmentsContainer');
            container.innerHTML = '';

            departments.forEach(dept => {
                const card = document.createElement('div');
                card.className = 'bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition';
                
                card.innerHTML = `
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">${dept.name}</h3>
                            <p class="text-sm text-gray-500 font-mono">${dept.code}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full ${dept.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
                            ${dept.is_active ? 'ACTIVE' : 'INACTIVE'}
                        </span>
                    </div>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-users w-5 text-indigo-600"></i>
                            <span>${dept.total_employees} Employees</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-ticket-alt w-5 text-indigo-600"></i>
                            <span>${dept.active_tickets} Active Tickets</span>
                        </div>
                    </div>

                    <div class="flex space-x-2">
                        <button onclick="editDepartment(${dept.id})" 
                            class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 font-semibold">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </button>
                        <button onclick="manageDepartmentEmployees(${dept.id})" 
                            class="flex-1 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 font-semibold">
                            <i class="fas fa-users mr-1"></i> Employees
                        </button>
                        <button onclick="toggleDepartmentStatus(${dept.id}, ${dept.is_active})" 
                            class="px-4 py-2 ${dept.is_active ? 'bg-red-600' : 'bg-green-600'} text-white rounded-lg hover:opacity-90">
                            <i class="fas fa-${dept.is_active ? 'times' : 'check'}"></i>
                        </button>
                    </div>
                `;

                container.appendChild(card);
            });
        }

        // Modal functions
        function openAddDepartmentModal() {
            document.getElementById('modalTitle').textContent = 'Add Department';
            document.getElementById('departmentForm').reset();
            document.getElementById('deptId').value = '';
            document.getElementById('departmentModal').classList.remove('hidden');
        }

        function closeDepartmentModal() {
            document.getElementById('departmentModal').classList.add('hidden');
        }

        function editDepartment(id) {
            const dept = departments.find(d => d.id === id);
            if (!dept) return;

            document.getElementById('modalTitle').textContent = 'Edit Department';
            document.getElementById('deptId').value = dept.id;
            document.getElementById('deptName').value = dept.name;
            document.getElementById('deptCode').value = dept.code;
            document.getElementById('departmentModal').classList.remove('hidden');
        }

        async function saveDepartment(event) {
            event.preventDefault();

            const deptData = {
                id: document.getElementById('deptId').value,
                name: document.getElementById('deptName').value,
                code: document.getElementById('deptCode').value,
                description: document.getElementById('deptDescription').value,
                email: document.getElementById('deptEmail').value,
                phone: document.getElementById('deptPhone').value,
                department_head_id: document.getElementById('deptHead').value || null,
                timezone: document.getElementById('deptTimezone').value
            };

            // In production, this would POST to API
            alert('Department saved! (In production, this would save to database)');
            closeDepartmentModal();
            await loadDepartments();
        }

        function manageDepartmentEmployees(deptId) {
            window.location.href = `settings-users.php?department_id=${deptId}`;
        }

        async function toggleDepartmentStatus(id, currentStatus) {
            const action = currentStatus ? 'deactivate' : 'activate';
            if (confirm(`Are you sure you want to ${action} this department?`)) {
                alert(`Department ${action}d! (In production, this would update the database)`);
                await loadDepartments();
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', init);
    </script>
    <script src="js/config.js"></script>
</body>
</html>
