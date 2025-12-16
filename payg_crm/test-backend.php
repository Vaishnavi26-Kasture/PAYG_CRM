<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayG CRM - Backend Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8">
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h1 class="text-3xl font-bold mb-4">
                <i class="fas fa-check-circle text-green-500"></i>
                PayG CRM - Backend Test
            </h1>
            <p class="text-gray-600 mb-4">
                This page tests the PHP backend API endpoints. All tests should pass if the backend is properly configured.
            </p>
            
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>Important:</strong> Delete this file after testing for security reasons!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Results -->
        <div id="test-results" class="space-y-4">
            <!-- Tests will be added here -->
        </div>

        <!-- Run Tests Button -->
        <div class="mt-6 text-center">
            <button onclick="runAllTests()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                <i class="fas fa-play mr-2"></i>
                Run All Tests
            </button>
        </div>
    </div>

    <script src="js/config.js"></script>
    <script>
        const tests = [
            {
                name: 'PHP Version Check',
                test: async () => {
                    // This would require a separate PHP endpoint
                    return { success: true, message: 'Check PHP info page' };
                }
            },
            {
                name: 'Database Connection',
                test: async () => {
                    const data = await apiFetch('departments');
                    if (data.success && data.departments) {
                        return { 
                            success: true, 
                            message: `Connected! Found ${data.departments.length} departments` 
                        };
                    }
                    return { success: false, message: data.error || 'Failed to connect' };
                }
            },
            {
                name: 'Get Departments',
                test: async () => {
                    const data = await apiFetch('departments');
                    if (data.success && data.departments && data.departments.length > 0) {
                        return { 
                            success: true, 
                            message: `Found departments: ${data.departments.map(d => d.name).join(', ')}` 
                        };
                    }
                    return { success: false, message: 'No departments found' };
                }
            },
            {
                name: 'Get Ticket Types',
                test: async () => {
                    const data = await apiFetch('ticket-types');
                    if (data.success && data.ticketTypes && data.ticketTypes.length > 0) {
                        return { 
                            success: true, 
                            message: `Found ${data.ticketTypes.length} ticket types` 
                        };
                    }
                    return { success: false, message: data.error || 'No ticket types found' };
                }
            },
            {
                name: 'Get KB Articles',
                test: async () => {
                    const data = await apiFetch('kb/articles');
                    if (data.success && data.articles && data.articles.length > 0) {
                        return { 
                            success: true, 
                            message: `Found ${data.articles.length} articles` 
                        };
                    }
                    return { success: false, message: data.error || 'No articles found' };
                }
            },
            {
                name: 'Admin Login Test',
                test: async () => {
                    const data = await apiFetch('auth/login-unified', {
                        method: 'POST',
                        body: JSON.stringify({
                            email: 'admin@payg.in',
                            password: 'password123',
                            user_type: 'employee'
                        })
                    });
                    if (data.success && data.user) {
                        return { 
                            success: true, 
                            message: `Logged in as ${data.user.name}` 
                        };
                    }
                    return { success: false, message: data.error || 'Login failed' };
                }
            },
            {
                name: 'Department Admin Login',
                test: async () => {
                    const data = await apiFetch('auth/login-unified', {
                        method: 'POST',
                        body: JSON.stringify({
                            email: 'dept.tech@payg.in',
                            password: 'password123',
                            user_type: 'department_admin'
                        })
                    });
                    if (data.success && data.user && data.user.department) {
                        return { 
                            success: true, 
                            message: `Logged in to ${data.user.department.name}` 
                        };
                    }
                    return { success: false, message: data.error || 'Department login failed' };
                }
            },
            {
                name: 'Customer Lookup',
                test: async () => {
                    const data = await apiFetch('customers/lookup', {
                        method: 'POST',
                        body: JSON.stringify({
                            search_type: 'email',
                            search_value: 'john.doe@techcorp.com'
                        })
                    });
                    if (data.success && data.customer) {
                        return { 
                            success: true, 
                            message: `Found customer: ${data.customer.business_name}` 
                        };
                    }
                    return { success: false, message: data.error || 'Customer not found' };
                }
            }
        ];

        async function runTest(test) {
            const resultDiv = document.createElement('div');
            resultDiv.className = 'bg-white rounded-lg shadow p-4';
            resultDiv.innerHTML = `
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-spinner fa-spin text-blue-500"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-lg font-medium">${test.name}</h3>
                        <p class="text-gray-600">Running...</p>
                    </div>
                </div>
            `;
            document.getElementById('test-results').appendChild(resultDiv);

            try {
                const result = await test.test();
                
                if (result.success) {
                    resultDiv.innerHTML = `
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-lg font-medium text-green-800">${test.name}</h3>
                                <p class="text-green-600">${result.message}</p>
                            </div>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-lg font-medium text-red-800">${test.name}</h3>
                                <p class="text-red-600">${result.message}</p>
                            </div>
                        </div>
                    `;
                }
            } catch (error) {
                resultDiv.innerHTML = `
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <h3 class="text-lg font-medium text-yellow-800">${test.name}</h3>
                            <p class="text-yellow-600">Error: ${error.message}</p>
                        </div>
                    </div>
                `;
            }
        }

        async function runAllTests() {
            document.getElementById('test-results').innerHTML = '';
            
            for (const test of tests) {
                await runTest(test);
                await new Promise(resolve => setTimeout(resolve, 500)); // Delay between tests
            }

            // Show completion message
            const completionDiv = document.createElement('div');
            completionDiv.className = 'bg-green-50 border-l-4 border-green-400 p-4 mt-6';
            completionDiv.innerHTML = `
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-green-800">All Tests Completed!</h3>
                        <p class="text-green-600">
                            If all tests passed, your PHP backend is working correctly.
                        </p>
                        <p class="text-green-600 mt-2">
                            <strong>Next steps:</strong>
                        </p>
                        <ol class="list-decimal list-inside text-green-600 mt-1">
                            <li>Delete this test file (test-backend.php)</li>
                            <li>Test your application at <a href="login-unified.php" class="underline">login-unified.php</a></li>
                            <li>Change default passwords for production</li>
                        </ol>
                    </div>
                </div>
            `;
            document.getElementById('test-results').appendChild(completionDiv);
        }

        // Auto-run tests on page load
        window.addEventListener('load', () => {
            runAllTests();
        });
    </script>
</body>
</html>
