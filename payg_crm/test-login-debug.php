<?php
/**
 * Login Debug Test Page
 * This page helps diagnose login issues
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Debug Test - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">🔍 Login Debug Test</h1>
            
            <!-- Database Connection Test -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">1. Database Connection Test</h2>
                <div id="dbTest" class="text-gray-600">Testing...</div>
            </div>
            
            <!-- Users Table Check -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">2. Users in Database</h2>
                <div id="usersTest" class="text-gray-600">Checking...</div>
            </div>
            
            <!-- API Test -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">3. Login API Test</h2>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email:</label>
                    <input type="email" id="testEmail" value="admin@payg.in" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password:</label>
                    <input type="password" id="testPassword" value="password123" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>
                <button onclick="testLogin()" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Test Login
                </button>
                <div id="apiTest" class="mt-4 text-gray-600"></div>
            </div>
            
            <!-- Password Hash Verification -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">4. Password Hash Test</h2>
                <div id="hashTest" class="text-gray-600">Testing...</div>
            </div>
        </div>
    </div>

    <script>
        // Test 1: Database Connection
        fetch('<?php echo $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']; ?>/test-db-connection.php')
            .then(r => r.json())
            .then(data => {
                document.getElementById('dbTest').innerHTML = data.success 
                    ? '<span class="text-green-600">✅ Database connected successfully!</span><br><pre class="mt-2 text-sm">' + JSON.stringify(data, null, 2) + '</pre>'
                    : '<span class="text-red-600">❌ Database connection failed!</span><br><pre class="mt-2 text-sm">' + JSON.stringify(data, null, 2) + '</pre>';
            })
            .catch(err => {
                document.getElementById('dbTest').innerHTML = 
                    '<span class="text-red-600">❌ Error: ' + err.message + '</span>';
            });
        
        // Test 2: Check Users
        fetch('<?php echo $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']; ?>/test-users.php')
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    let html = '<span class="text-green-600">✅ Found ' + data.count + ' users</span><br>';
                    html += '<div class="mt-2 overflow-x-auto"><table class="min-w-full text-sm">';
                    html += '<tr class="border-b"><th class="text-left p-2">Email</th><th class="text-left p-2">Type</th><th class="text-left p-2">Active</th><th class="text-left p-2">Hash Preview</th></tr>';
                    data.users.forEach(u => {
                        html += '<tr class="border-b">';
                        html += '<td class="p-2">' + u.email + '</td>';
                        html += '<td class="p-2">' + u.user_type + '</td>';
                        html += '<td class="p-2">' + (u.is_active ? '✅' : '❌') + '</td>';
                        html += '<td class="p-2 text-xs">' + u.password_hash.substring(0, 20) + '...</td>';
                        html += '</tr>';
                    });
                    html += '</table></div>';
                    document.getElementById('usersTest').innerHTML = html;
                } else {
                    document.getElementById('usersTest').innerHTML = 
                        '<span class="text-red-600">❌ Error: ' + data.error + '</span>';
                }
            })
            .catch(err => {
                document.getElementById('usersTest').innerHTML = 
                    '<span class="text-red-600">❌ Error: ' + err.message + '</span>';
            });
        
        // Test 3: Login API
        function testLogin() {
            const email = document.getElementById('testEmail').value;
            const password = document.getElementById('testPassword').value;
            
            document.getElementById('apiTest').innerHTML = '<span class="text-blue-600">Testing login...</span>';
            
            fetch('<?php echo $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']; ?>/api/auth/login-unified', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('apiTest').innerHTML = 
                        '<span class="text-green-600">✅ Login successful!</span><br><pre class="mt-2 text-xs overflow-x-auto">' + 
                        JSON.stringify(data, null, 2) + '</pre>';
                } else {
                    document.getElementById('apiTest').innerHTML = 
                        '<span class="text-red-600">❌ Login failed!</span><br><pre class="mt-2 text-xs overflow-x-auto">' + 
                        JSON.stringify(data, null, 2) + '</pre>';
                }
            })
            .catch(err => {
                document.getElementById('apiTest').innerHTML = 
                    '<span class="text-red-600">❌ Network Error: ' + err.message + '</span>';
            });
        }
        
        // Test 4: Password Hash
        fetch('<?php echo $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST']; ?>/test-password-hash.php')
            .then(r => r.json())
            .then(data => {
                let html = '<div class="text-sm">';
                html += '<p><strong>Test Hash:</strong> <code class="text-xs">' + data.hash + '</code></p>';
                html += '<p class="mt-2"><strong>Verification Test:</strong> ';
                html += data.verified ? '<span class="text-green-600">✅ Password verification works!</span>' : '<span class="text-red-600">❌ Verification failed</span>';
                html += '</p></div>';
                document.getElementById('hashTest').innerHTML = html;
            })
            .catch(err => {
                document.getElementById('hashTest').innerHTML = 
                    '<span class="text-red-600">❌ Error: ' + err.message + '</span>';
            });
    </script>
</body>
</html>
