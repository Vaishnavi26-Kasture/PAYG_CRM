<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Login - PayG SuperChat CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .login-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="login-card rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-headset text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">PayG SuperChat CRM</h1>
            <p class="text-gray-600">Agent Portal Login</p>
        </div>

        <!-- Alert Messages -->
        <div id="alertMessage" class="hidden mb-4 p-4 rounded-lg"></div>

        <!-- Login Form -->
        <form id="loginForm" class="space-y-6">
            <!-- Email Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2"></i>Email Address
                </label>
                <input 
                    type="email" 
                    id="email" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition"
                    placeholder="agent@payg.in"
                    value="admin@payg.in"
                />
            </div>

            <!-- Password Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent transition"
                        placeholder="••••••••"
                        value="admin123"
                    />
                    <button 
                        type="button" 
                        id="togglePassword"
                        class="absolute right-3 top-3 text-gray-500 hover:text-gray-700"
                    >
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" id="rememberMe" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-600">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
                <a href="#" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                    Forgot password?
                </a>
            </div>

            <!-- Login Button -->
            <button 
                type="submit" 
                id="loginBtn"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition duration-200 shadow-lg"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm font-semibold text-blue-800 mb-2">
                <i class="fas fa-info-circle mr-2"></i>Demo Credentials:
            </p>
            <div class="text-sm text-blue-700 space-y-1">
                <p><strong>Email:</strong> admin@payg.in</p>
                <p><strong>Password:</strong> admin123</p>
            </div>
        </div>

        <!-- Teams Quick Access -->
        <div class="mt-6 grid grid-cols-2 gap-3">
            <button onclick="fillCredentials('sales1@payg.in')" class="p-3 bg-blue-50 hover:bg-blue-100 rounded-lg text-center transition">
                <i class="fas fa-chart-line text-blue-600 text-xl mb-1"></i>
                <p class="text-xs text-gray-700 font-medium">Sales Team</p>
            </button>
            <button onclick="fillCredentials('service1@payg.in')" class="p-3 bg-green-50 hover:bg-green-100 rounded-lg text-center transition">
                <i class="fas fa-headset text-green-600 text-xl mb-1"></i>
                <p class="text-xs text-gray-700 font-medium">Service Team</p>
            </button>
            <button onclick="fillCredentials('tech1@payg.in')" class="p-3 bg-purple-50 hover:bg-purple-100 rounded-lg text-center transition">
                <i class="fas fa-code text-purple-600 text-xl mb-1"></i>
                <p class="text-xs text-gray-700 font-medium">Technical Team</p>
            </button>
            <button onclick="fillCredentials('accounts1@payg.in')" class="p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg text-center transition">
                <i class="fas fa-dollar-sign text-yellow-600 text-xl mb-1"></i>
                <p class="text-xs text-gray-700 font-medium">Accounts Team</p>
            </button>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>© 2025 PayG SuperChat CRM. All rights reserved.</p>
            <p class="mt-2">
                <a href="#" class="text-purple-600 hover:text-purple-700">Privacy Policy</a> • 
                <a href="#" class="text-purple-600 hover:text-purple-700">Terms of Service</a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Fill credentials for demo
        function fillCredentials(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'admin123';
        }

        // Show alert message
        function showAlert(message, type = 'error') {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.className = `mb-4 p-4 rounded-lg ${
                type === 'error' ? 'bg-red-50 border border-red-200 text-red-800' :
                type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' :
                'bg-blue-50 border border-blue-200 text-blue-800'
            }`;
            alertDiv.innerHTML = `
                <i class="fas fa-${type === 'error' ? 'exclamation-circle' : type === 'success' ? 'check-circle' : 'info-circle'} mr-2"></i>
                ${message}
            `;
            alertDiv.classList.remove('hidden');
            
            if (type === 'success') {
                setTimeout(() => alertDiv.classList.add('hidden'), 3000);
            }
        }

        // Handle form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const loginBtn = document.getElementById('loginBtn');
            
            // Disable button
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Signing in...';
            
            try {
                const data = await apiFetch('auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                
                if (response.ok && data.success) {
                    showAlert('Login successful! Redirecting to dashboard...', 'success');
                    
                    // Store user info in localStorage
                    localStorage.setItem('agent', JSON.stringify(data.agent));
                    
                    // Redirect to dashboard after 1 second
                    setTimeout(() => {
                        window.location.href = '/dashboard.php';
                    }, 1000);
                } else {
                    showAlert(data.error || 'Invalid credentials. Please try again.', 'error');
                    loginBtn.disabled = false;
                    loginBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i>Sign In';
                }
            } catch (error) {
                console.error('login error:', error);
                showAlert('Connection error. Please check if the server is running.', 'error');
                loginBtn.disabled = false;
                loginBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i>Sign In';
            }
        });

        // Check if already logged in
        window.addEventListener('load', function() {
            const agent = localStorage.getItem('agent');
            if (agent) {
                // Verify session is still valid
                apiFetch('auth/me')
                    .then(data => data)
                    .then(data => {
                        if (data.agent) {
                            window.location.href = '/dashboard.php';
                        }
                    })
                    .catch(() => {
                        localStorage.removeItem('agent');
                    });
            }
        });
    </script>
    <script src="js/config.js"></script>
</body>
</html>
