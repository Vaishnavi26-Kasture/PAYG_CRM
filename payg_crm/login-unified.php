<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayG CRM - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .user-type-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .user-type-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .user-type-card.selected {
            border: 3px solid #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl w-full">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-20 h-20 rounded-2xl flex items-center justify-center shadow-xl">
                        <i class="fas fa-headset text-4xl"></i>
                    </div>
                </div>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-2">
                    Welcome to PayG CRM
                </h2>
                <p class="text-gray-600 text-lg">Multi-User Support System</p>
            </div>

            <!-- User Type Selection -->
            <div id="userTypeSelection" class="mb-8">
                <h3 class="text-xl font-semibold text-gray-800 text-center mb-6">Select Login Type</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Employee Login -->
                    <div class="user-type-card bg-white rounded-xl shadow-lg p-8 text-center" onclick="selectUserType('employee')">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-tie text-3xl text-blue-600"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Employee</h4>
                        <p class="text-sm text-gray-600">For staff members and agents</p>
                    </div>

                    <!-- Client Login -->
                    <div class="user-type-card bg-white rounded-xl shadow-lg p-8 text-center" onclick="selectUserType('client')">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-3xl text-green-600"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Client</h4>
                        <p class="text-sm text-gray-600">For customers and businesses</p>
                    </div>

                    <!-- Department Login -->
                    <div class="user-type-card bg-white rounded-xl shadow-lg p-8 text-center" onclick="selectUserType('department_admin')">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-users text-3xl text-purple-600"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Department</h4>
                        <p class="text-sm text-gray-600">For department managers</p>
                    </div>
                </div>
            </div>

            <!-- Login Form (Hidden initially) -->
            <div id="loginForm" class="hidden">
                <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md mx-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-gray-800">
                            <span id="loginTitle">Employee Login</span>
                        </h3>
                        <button onclick="backToSelection()" class="text-gray-600 hover:text-gray-800">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                    </div>

                    <form id="authForm" onsubmit="handleLogin(event)">
                        <input type="hidden" id="userType" value="">

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                                Email Address
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </span>
                                <input id="email" type="email" required
                                    class="w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    placeholder="your@email.com">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                                Password
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </span>
                                <input id="password" type="password" required
                                    class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    placeholder="••••••••">
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i id="passwordIcon" class="fas fa-eye text-gray-400"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox h-4 w-4 text-indigo-600">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800">Forgot password?</a>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-4 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition duration-300 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </button>
                    </form>

                    <!-- Demo Credentials -->
                    <div id="demoCredentials" class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Demo Credentials:</h4>
                        <div id="credentialsList" class="space-y-1 text-xs text-gray-600">
                            <!-- Will be populated based on user type -->
                        </div>
                    </div>

                    <!-- Client Registration Link -->
                    <div id="registerLink" class="hidden mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Don't have an account? 
                            <a href="/client-register.php" class="text-indigo-600 hover:text-indigo-800 font-semibold">Register as Client</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedType = null;

        function selectUserType(type) {
            selectedType = type;
            
            // Hide user type selection
            document.getElementById('userTypeSelection').classList.add('hidden');
            document.getElementById('loginForm').classList.remove('hidden');
            
            // Update form based on type
            document.getElementById('userType').value = type;
            
            // Update title and demo credentials
            updateLoginForm(type);
        }

        function updateLoginForm(type) {
            const titles = {
                'employee': 'Employee Login',
                'client': 'Client Login',
                'department_admin': 'Department Login'
            };
            
            const credentials = {
                'employee': [
                    '• Admin: admin@payg.in / password123',
                    '• Sales: sarah.williams@payg.in / password123',
                    '• Support: mike.johnson@payg.in / password123',
                    '• Tech: raj.sharma@payg.in / password123',
                    '• Accounts: priya.patel@payg.in / password123'
                ],
                'client': [
                    '• john.doe@techcorp.com / password123',
                    '• jane.smith@digitalsol.com / password123',
                    '• alex.brown@startup.io / password123'
                ],
                'department_admin': [
                    '• Sales Dept: dept.sales@payg.in / password123',
                    '• Service Dept: dept.service@payg.in / password123',
                    '• Tech Dept: dept.tech@payg.in / password123',
                    '• Accounts Dept: dept.accounts@payg.in / password123'
                ]
            };
            
            document.getElementById('loginTitle').textContent = titles[type];
            document.getElementById('credentialsList').innerHTML = credentials[type].join('<br>');
            
            // Show register link only for clients
            if (type === 'client') {
                document.getElementById('registerLink').classList.remove('hidden');
            } else {
                document.getElementById('registerLink').classList.add('hidden');
            }
        }

        function backToSelection() {
            document.getElementById('userTypeSelection').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            selectedType = null;
            document.getElementById('authForm').reset();
        }

        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        async function handleLogin(event) {
            event.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const userType = document.getElementById('userType').value;
            
            try {
                // apiFetch already returns parsed JSON, not a Response object
                const data = await apiFetch('auth/login-unified', {
                    method: 'POST',
                    body: JSON.stringify({ email, password, user_type: userType })
                });
                
                if (data.success) {
                    // Store user info
                    localStorage.setItem('user', JSON.stringify(data.user));
                    localStorage.setItem('userType', userType);
                    
                    // Redirect based on user type
                    const redirects = {
                        'employee': './dashboard-employee.php',
                        'client': './dashboard-client.php',
                        'department_admin': './dashboard-department.php'
                    };
                    
                    window.location.href = redirects[userType];
                } else {
                    alert('Login failed: ' + (data.message || 'Invalid credentials'));
                }
            } catch (error) {
                console.error('Login error:', error);
                alert('Login error. Please try again.');
            }
        }
    </script>
    <script src="js/config.js"></script>
</body>
</html>
