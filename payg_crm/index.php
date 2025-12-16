<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayG SuperChat CRM - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white w-12 h-12 rounded-full flex items-center justify-center">
                        <i class="fas fa-headset text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">PayG SuperChat CRM</h1>
                        <p class="text-sm text-gray-600">Multi-Channel Customer Support Platform</p>
                    </div>
                </div>
                <a href="/login-unified.php" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-5xl font-bold mb-6">Complete CRM Solution</h2>
            <p class="text-xl mb-8 opacity-90">AI-Powered Multi-Channel Customer Support System</p>
            <div class="flex justify-center space-x-4">
                <a href="/login-unified.php" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Get Started
                </a>
                <a href="#features" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                    Learn More
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="max-w-7xl mx-auto px-4 py-16">
        <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Key Features</h3>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-blue-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Multi-Channel Support</h4>
                <p class="text-gray-600">Handle customer inquiries across Chat, Calls, Email, and WhatsApp - all in one unified platform.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-robot text-purple-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">AI-Powered Routing</h4>
                <p class="text-gray-600">Intelligent keyword-based routing automatically assigns tickets to the right team with 85-90% accuracy.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-clock text-green-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">SLA Management</h4>
                <p class="text-gray-600">Automatic SLA calculation and tracking ensures timely responses and resolution of customer issues.</p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-users text-yellow-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Team Dashboards</h4>
                <p class="text-gray-600">Separate dashboards for Sales, Service, Technical, and Accounts teams with focused workflows.</p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-user-circle text-indigo-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Customer 360°</h4>
                <p class="text-gray-600">Complete customer view with unified interaction history across all channels and touchpoints.</p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition">
                <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-red-600 text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Analytics & Reports</h4>
                <p class="text-gray-600">Comprehensive reporting with agent performance, SLA compliance, and system uptime metrics.</p>
            </div>
        </div>
    </div>

    <!-- Channels Section -->
    <div class="bg-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h3 class="text-3xl font-bold text-center text-gray-800 mb-12">Supported Channels</h3>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl text-center shadow-lg">
                    <i class="fas fa-comments text-blue-600 text-4xl mb-3"></i>
                    <h4 class="font-bold text-gray-800 mb-2">Live Chat</h4>
                    <p class="text-sm text-gray-600">AI-powered chat widget</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-lg">
                    <i class="fas fa-phone text-green-600 text-4xl mb-3"></i>
                    <h4 class="font-bold text-gray-800 mb-2">Voice Calls</h4>
                    <p class="text-sm text-gray-600">RBI-compliant 1600XXX</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-lg">
                    <i class="fas fa-envelope text-purple-600 text-4xl mb-3"></i>
                    <h4 class="font-bold text-gray-800 mb-2">Email</h4>
                    <p class="text-sm text-gray-600">Unified inbox & threading</p>
                </div>
                <div class="bg-white p-6 rounded-xl text-center shadow-lg">
                    <i class="fab fa-whatsapp text-green-500 text-4xl mb-3"></i>
                    <h4 class="font-bold text-gray-800 mb-2">WhatsApp</h4>
                    <p class="text-sm text-gray-600">Chat & Voice calls</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">27</div>
                <div class="text-gray-600">Complete Screens</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-indigo-600 mb-2">30+</div>
                <div class="text-gray-600">API Endpoints</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">20+</div>
                <div class="text-gray-600">Database Tables</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">4</div>
                <div class="text-gray-600">Specialized Teams</div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-3xl font-bold mb-4">Ready to Transform Your Customer Support?</h3>
            <p class="text-xl mb-8 opacity-90">Get started with PayG SuperChat CRM today</p>
            <a href="/login-unified.php" class="inline-block bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                <i class="fas fa-rocket mr-2"></i>Launch CRM
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h4 class="font-bold mb-4">PayG SuperChat CRM</h4>
                    <p class="text-sm text-gray-400">Complete multi-channel customer support platform with AI-powered routing.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Features</h4>
                    <ul class="text-sm text-gray-400 space-y-2">
                        <li>Multi-Channel Support</li>
                        <li>AI Routing</li>
                        <li>SLA Management</li>
                        <li>Team Dashboards</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Support</h4>
                    <ul class="text-sm text-gray-400 space-y-2">
                        <li>Email: Care@payg.in</li>
                        <li>Service: CSD@payg.in</li>
                        <li>Helpline: 1600XXX</li>
                        <li>Knowledge Base</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="text-sm text-gray-400 space-y-2">
                        <li><a href="/login-unified.php" class="hover:text-white">Login</a></li>
                        <li><a href="/api/" class="hover:text-white">API Documentation</a></li>
                        <li><a href="/README.md" class="hover:text-white">Developer Guide</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
                © 2025 PayG SuperChat CRM. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- PayG AI Chat Widget - Disabled for now -->
    <!-- <script src="/chat-widget.js"></script> -->
</body>
</html