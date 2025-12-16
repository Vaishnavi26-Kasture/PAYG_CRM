<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Ticket - PayG CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .channel-btn { transition: all 0.3s ease; }
        .channel-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.05);
        }
        .form-section { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/dashboard.php" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-indigo-600"></i>
                        <span class="text-gray-700 font-semibold">Back to Dashboard</span>
                    </a>
                </div>
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-user-circle text-2xl text-gray-600"></i>
                        <span id="agentName" class="text-gray-700 font-medium">Agent</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-ticket-alt text-indigo-600 mr-3"></i>
                Create New Ticket
            </h1>
            <p class="text-gray-600">Create a new customer support ticket across any channel</p>
        </div>

        <!-- Channel Selection -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Channel</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <button onclick="selectChannel('chat')" class="channel-btn active p-4 border-2 border-gray-300 rounded-lg hover:border-indigo-500 text-center" id="btn-chat">
                    <i class="fas fa-comments text-3xl mb-2"></i>
                    <div class="font-semibold">Chat</div>
                    <div class="text-xs text-gray-500">Live Chat Support</div>
                </button>
                <button onclick="selectChannel('email')" class="channel-btn p-4 border-2 border-gray-300 rounded-lg hover:border-indigo-500 text-center" id="btn-email">
                    <i class="fas fa-envelope text-3xl mb-2"></i>
                    <div class="font-semibold">Email</div>
                    <div class="text-xs text-gray-500">care@payg.in</div>
                </button>
                <button onclick="selectChannel('phone')" class="channel-btn p-4 border-2 border-gray-300 rounded-lg hover:border-indigo-500 text-center" id="btn-phone">
                    <i class="fas fa-phone text-3xl mb-2"></i>
                    <div class="font-semibold">Phone</div>
                    <div class="text-xs text-gray-500">1600XXX</div>
                </button>
                <button onclick="selectChannel('whatsapp')" class="channel-btn p-4 border-2 border-gray-300 rounded-lg hover:border-indigo-500 text-center" id="btn-whatsapp">
                    <i class="fab fa-whatsapp text-3xl mb-2"></i>
                    <div class="font-semibold">WhatsApp</div>
                    <div class="text-xs text-gray-500">Chat & Calls</div>
                </button>
            </div>
        </div>

        <!-- Ticket Form -->
        <form id="ticketForm" class="space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow-md p-6 form-section">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user text-indigo-600 mr-2"></i>
                    Customer Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Customer Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="customerName" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Enter customer name">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="customerEmail" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="customer@example.com">
                        <button type="button" onclick="sendOTP('email')" class="mt-2 text-sm text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-paper-plane mr-1"></i>Send OTP
                        </button>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mobile Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="customerMobile" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="+91 XXXXX XXXXX">
                        <button type="button" onclick="sendOTP('mobile')" class="mt-2 text-sm text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-paper-plane mr-1"></i>Send OTP
                        </button>
                    </div>
                    <div id="otpSection" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Enter OTP <span class="text-red-500">*</span>
                        </label>
                        <div class="flex space-x-2">
                            <input type="text" id="otpCode" maxlength="6"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="6-digit OTP">
                            <button type="button" onclick="verifyOTP()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                <i class="fas fa-check mr-1"></i>Verify
                            </button>
                        </div>
                        <div id="otpStatus" class="mt-2 text-sm"></div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Business Name
                        </label>
                        <input type="text" id="businessName"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Optional">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Website
                        </label>
                        <input type="url" id="website"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="https://example.com">
                    </div>
                </div>
            </div>

            <!-- Ticket Details -->
            <div class="bg-white rounded-lg shadow-md p-6 form-section">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-clipboard-list text-indigo-600 mr-2"></i>
                    Ticket Details
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="subject" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Brief description of the issue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" required rows="5"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Detailed description of the issue or inquiry..."></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Priority <span class="text-red-500">*</span>
                            </label>
                            <select id="priority" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Select Priority</option>
                                <option value="low">🟢 Low - General inquiry</option>
                                <option value="medium">🟡 Medium - Standard request</option>
                                <option value="high">🟠 High - Urgent issue</option>
                                <option value="critical">🔴 Critical - System down</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Assign to Team
                            </label>
                            <select id="assignTeam"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="">Auto-assign (AI Routing)</option>
                                <option value="1">Sales Team</option>
                                <option value="2">Service Team</option>
                                <option value="3">Technical Team</option>
                                <option value="4">Accounts Team</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- AI Routing Analysis -->
                    <div id="aiAnalysis" class="bg-gradient-to-r from-purple-50 to-indigo-50 p-4 rounded-lg border border-purple-200" style="display: none;">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-robot text-2xl text-purple-600 mt-1"></i>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 mb-2">AI Routing Analysis</h4>
                                <div id="aiResult" class="space-y-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Channel-Specific Fields -->
            <div id="channelSpecific" class="bg-white rounded-lg shadow-md p-6 form-section">
                <!-- This will be populated based on channel selection -->
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between items-center">
                <button type="button" onclick="window.location.href='/dashboard.php'"
                    class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                    <i class="fas fa-times mr-2"></i>Cancel
                </button>
                <div class="space-x-4">
                    <button type="button" onclick="analyzeWithAI()"
                        class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold">
                        <i class="fas fa-brain mr-2"></i>AI Analyze
                    </button>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 font-semibold shadow-lg">
                        <i class="fas fa-check mr-2"></i>Create Ticket
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Chat Widget -->
    <script src="/chat-widget.js"></script>

    <script>
        let selectedChannel = 'chat';
        let otpVerified = false;
        let otpSentTo = null;

        // Load agent info
        const agentData = JSON.parse(localStorage.getItem('agent') || '{"name":"Agent"}');
        document.getElementById('agentName').textContent = agentData.name;

        function selectChannel(channel) {
            selectedChannel = channel;
            
            // Update button states
            document.querySelectorAll('.channel-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.getElementById(`btn-${channel}`).classList.add('active');
            
            // Update channel-specific fields
            updateChannelFields(channel);
        }

        function updateChannelFields(channel) {
            const container = document.getElementById('channelSpecific');
            let html = '<h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">';
            
            switch(channel) {
                case 'chat':
                    html += '<i class="fas fa-comments text-indigo-600 mr-2"></i>Chat Session Details</h3>';
                    html += `
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Chat Session ID</label>
                                <input type="text" id="chatSessionId" value="CHAT-${Date.now()}" readonly
                                    class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Initial Message</label>
                                <textarea id="chatMessage" rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Customer's initial message from chat..."></textarea>
                            </div>
                        </div>
                    `;
                    break;
                case 'email':
                    html += '<i class="fas fa-envelope text-indigo-600 mr-2"></i>Email Details</h3>';
                    html += `
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Received At</label>
                                    <input type="text" value="care@payg.in" readonly
                                        class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email ID</label>
                                    <input type="text" id="emailId" value="EMAIL-${Date.now()}" readonly
                                        class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Attachments</label>
                                <input type="file" multiple
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    `;
                    break;
                case 'phone':
                    html += '<i class="fas fa-phone text-indigo-600 mr-2"></i>Call Details</h3>';
                    html += `
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Call ID</label>
                                    <input type="text" id="callId" value="CALL-${Date.now()}" readonly
                                        class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                                    <input type="text" id="callDuration" placeholder="MM:SS"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Call Recording</label>
                                <input type="file" accept="audio/*"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Call Notes</label>
                                <textarea id="callNotes" rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Notes from the phone conversation..."></textarea>
                            </div>
                        </div>
                    `;
                    break;
                case 'whatsapp':
                    html += '<i class="fab fa-whatsapp text-indigo-600 mr-2"></i>WhatsApp Details</h3>';
                    html += `
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Number</label>
                                    <input type="tel" id="whatsappNumber" placeholder="+91 XXXXX XXXXX"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Message Type</label>
                                    <select id="whatsappType"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="chat">Text Chat</option>
                                        <option value="voice">Voice Call</option>
                                        <option value="video">Video Call</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Initial Message</label>
                                <textarea id="whatsappMessage" rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                                    placeholder="Customer's initial WhatsApp message..."></textarea>
                            </div>
                        </div>
                    `;
                    break;
            }
            
            container.innerHTML = html;
        }

        // Send OTP
        async function sendOTP(type) {
            const identifier = type === 'email' 
                ? document.getElementById('customerEmail').value 
                : document.getElementById('customerMobile').value;
            
            if (!identifier) {
                alert(`Please enter ${type} first`);
                return;
            }
            
            try {
                const data = await apiFetch('otp/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ identifier, type })
                });
                
                
                if (data.success) {
                    otpSentTo = type;
                    document.getElementById('otpSection').style.display = 'block';
                    document.getElementById('otpStatus').innerHTML = 
                        `<span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>OTP sent to ${identifier}</span>`;
                    alert(`OTP sent to ${identifier}. Demo OTP: 123456`);
                } else {
                    alert('Failed to send OTP: ' + data.message);
                }
            } catch (error) {
                console.error('Error sending OTP:', error);
                alert('Error sending OTP. Please try again.');
            }
        }

        // Verify OTP
        async function verifyOTP() {
            const otpCode = document.getElementById('otpCode').value;
            const identifier = otpSentTo === 'email' 
                ? document.getElementById('customerEmail').value 
                : document.getElementById('customerMobile').value;
            
            if (!otpCode || otpCode.length !== 6) {
                alert('Please enter a valid 6-digit OTP');
                return;
            }
            
            try {
                const data = await apiFetch('otp/verify', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ identifier, otp_code: otpCode })
                });
                
                
                if (data.success) {
                    otpVerified = true;
                    document.getElementById('otpStatus').innerHTML = 
                        `<span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Verified successfully!</span>`;
                    document.getElementById('otpCode').disabled = true;
                    alert('OTP verified successfully!');
                } else {
                    document.getElementById('otpStatus').innerHTML = 
                        `<span class="text-red-600"><i class="fas fa-times-circle mr-1"></i>Invalid OTP. Please try again.</span>`;
                }
            } catch (error) {
                console.error('Error verifying OTP:', error);
                alert('Error verifying OTP. Please try again.');
            }
        }

        // AI Analysis
        async function analyzeWithAI() {
            const description = document.getElementById('description').value;
            
            if (!description || description.length < 10) {
                alert('Please enter a detailed description for AI analysis');
                return;
            }
            
            try {
                const data = await apiFetch('routing/analyze', {
                    method: 'POST',
                    body: JSON.stringify({ message: description })
                });
                
                if (data.success) {
                    const analysis = data.analysis;
                    document.getElementById('aiAnalysis').style.display = 'block';
                    document.getElementById('aiResult').innerHTML = `
                        <div class="text-sm">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="font-semibold">Suggested Team:</span>
                                <span class="px-3 py-1 bg-purple-600 text-white rounded-full text-xs font-semibold">
                                    ${analysis.suggested_team}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="font-semibold">Confidence:</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: ${analysis.confidence}%"></div>
                                </div>
                                <span class="text-xs font-semibold">${analysis.confidence}%</span>
                            </div>
                            <div class="text-xs text-gray-600">
                                <strong>Keywords detected:</strong> ${analysis.keywords.join(', ')}
                            </div>
                        </div>
                    `;
                    
                    // Auto-select the suggested team
                    const teamMap = {
                        'Sales': '1',
                        'Service': '2',
                        'Technical': '3',
                        'Accounts': '4'
                    };
                    document.getElementById('assignTeam').value = teamMap[analysis.suggested_team] || '';
                }
            } catch (error) {
                console.error('Error analyzing:', error);
                alert('Error performing AI analysis. Please try again.');
            }
        }

        // Form submission
        document.getElementById('ticketForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                channel: selectedChannel,
                customer: {
                    name: document.getElementById('customerName').value,
                    email: document.getElementById('customerEmail').value,
                    mobile: document.getElementById('customerMobile').value,
                    business_name: document.getElementById('businessName').value,
                    website: document.getElementById('website').value
                },
                subject: document.getElementById('subject').value,
                description: document.getElementById('description').value,
                priority: document.getElementById('priority').value,
                assigned_team_id: document.getElementById('assignTeam').value || null,
                otp_verified: otpVerified,
                created_by: agentData.id
            };
            
            try {
                const data = await apiFetch('tickets', {
                    method: 'POST',
                    body: JSON.stringify(formData)
                });
                
                if (data.success) {
                    alert(`Ticket created successfully!\nTicket Number: ${data.ticket.ticket_number}`);
                    window.location.href = '/dashboard.php';
                } else {
                    alert('Failed to create ticket: ' + data.message);
                }
            } catch (error) {
                console.error('Error creating ticket:', error);
                alert('Error creating ticket. Please try again.');
            }
        });

        // Initialize with default channel
        updateChannelFields('chat');
    </script>
    <script src="js/config.js"></script>
</body>
</html>
