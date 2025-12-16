/**
 * PayG SuperChat - Floating AI Chat Widget
 * Embeddable chat widget with AI-powered responses
 */

(function() {
    'use strict';

    // Widget configuration
    const config = {
        apiUrl: '/api',
        primaryColor: '#667eea',
        botName: 'PayG Assistant',
        welcomeMessage: 'Hi! 👋 I\'m your PayG support assistant. How can I help you today?',
        position: 'right' // 'right' or 'left'
    };

    // AI Knowledge Base
    const aiKnowledge = {
        pricing: {
            keywords: ['price', 'pricing', 'cost', 'plan', 'subscription', 'fee', 'charge', 'rate'],
            responses: [
                "Great question about our pricing! We offer flexible plans to suit businesses of all sizes.",
                "Our pricing is transparent and competitive. We have:",
                "• Starter Plan: Perfect for small businesses",
                "• Business Plan: Most popular for growing companies",
                "• Enterprise Plan: Custom solutions for large organizations",
                "",
                "Would you like me to connect you with our sales team for detailed pricing?"
            ]
        },
        api: {
            keywords: ['api', 'integration', 'developer', 'code', 'sdk', 'webhook', 'technical', 'documentation'],
            responses: [
                "I can help with API integration questions!",
                "",
                "Our API provides:",
                "• RESTful endpoints for all operations",
                "• Comprehensive documentation",
                "• SDKs for popular languages",
                "• Webhook support for real-time updates",
                "",
                "Would you like me to connect you with our technical team?"
            ]
        },
        payment: {
            keywords: ['payment', 'transaction', 'refund', 'invoice', 'billing', 'settlement', 'reconciliation'],
            responses: [
                "I understand payment-related questions are important.",
                "",
                "I can help with:",
                "• Payment methods and processing",
                "• Transaction status inquiries",
                "• Refund requests",
                "• Invoice and billing questions",
                "",
                "Let me connect you with our accounts team for immediate assistance."
            ]
        },
        support: {
            keywords: ['help', 'support', 'issue', 'problem', 'not working', 'error', 'question'],
            responses: [
                "I'm here to help! Let me understand your issue better.",
                "",
                "Our support team can assist with:",
                "• Account access issues",
                "• Technical troubleshooting",
                "• Feature guidance",
                "• General inquiries",
                "",
                "Would you like me to create a support ticket or connect you with an agent?"
            ]
        },
        callback: {
            keywords: ['callback', 'call back', 'call me', 'phone', 'contact', 'speak', 'talk'],
            responses: [
                "I'd be happy to arrange a callback for you!",
                "",
                "Please provide:",
                "• Your preferred phone number",
                "• Best time to call",
                "• Reason for callback",
                "",
                "Our team typically responds within 30 minutes during business hours."
            ]
        },
        greeting: {
            keywords: ['hi', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening'],
            responses: [
                "Hello! 👋 Welcome to PayG Support!",
                "",
                "I can help you with:",
                "• Product information and pricing",
                "• Technical support and API questions",
                "• Payment and billing inquiries",
                "• Account assistance",
                "",
                "What brings you here today?"
            ]
        },
        thanks: {
            keywords: ['thank', 'thanks', 'appreciate'],
            responses: [
                "You're very welcome! 😊",
                "",
                "Is there anything else I can help you with today?"
            ]
        }
    };

    // Chat state
    let chatState = {
        isOpen: false,
        messages: [],
        customerInfo: null,
        sessionId: null,
        otpSent: false,
        otpVerified: false,
        ticketNumber: null
    };

    // Create widget HTML
    function createWidget() {
        const widgetHTML = `
            <!-- Floating Chat Button -->
            <div id="paygChatButton" class="payg-chat-button" style="
                position: fixed;
                bottom: 20px;
                ${config.position}: 20px;
                width: 60px;
                height: 60px;
                border-radius: 50%;
                background: linear-gradient(135deg, ${config.primaryColor} 0%, #764ba2 100%);
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 999999;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            ">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <div class="payg-notification-badge" style="
                    position: absolute;
                    top: -5px;
                    right: -5px;
                    background: #ef4444;
                    color: white;
                    width: 20px;
                    height: 20px;
                    border-radius: 50%;
                    font-size: 11px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: bold;
                    display: none;
                ">1</div>
            </div>

            <!-- Chat Window -->
            <div id="paygChatWindow" style="
                position: fixed;
                bottom: 90px;
                ${config.position}: 20px;
                width: 380px;
                height: 600px;
                max-height: 80vh;
                background: white;
                border-radius: 16px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.12);
                display: none;
                flex-direction: column;
                z-index: 999998;
                overflow: hidden;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            ">
                <!-- Header -->
                <div style="
                    background: linear-gradient(135deg, ${config.primaryColor} 0%, #764ba2 100%);
                    color: white;
                    padding: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                ">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="
                            width: 40px;
                            height: 40px;
                            background: rgba(255,255,255,0.2);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                <path d="M12 2C6.48 2 2 6.48 2 12c0 1.54.36 3 .97 4.29L2 22l5.71-.97C9 21.64 10.46 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 16px;">${config.botName}</div>
                            <div style="font-size: 12px; opacity: 0.9;">
                                <span class="payg-status-indicator" style="
                                    display: inline-block;
                                    width: 6px;
                                    height: 6px;
                                    background: #10b981;
                                    border-radius: 50%;
                                    margin-right: 5px;
                                "></span>
                                Online
                            </div>
                        </div>
                    </div>
                    <button id="paygCloseChat" style="
                        background: transparent;
                        border: none;
                        color: white;
                        cursor: pointer;
                        padding: 5px;
                        font-size: 24px;
                        line-height: 1;
                        opacity: 0.8;
                    ">×</button>
                </div>

                <!-- Messages Container -->
                <div id="paygMessages" style="
                    flex: 1;
                    overflow-y: auto;
                    padding: 20px;
                    background: #f9fafb;
                "></div>

                <!-- Quick Replies (shown initially) -->
                <div id="paygQuickReplies" style="
                    padding: 15px 20px;
                    background: white;
                    border-top: 1px solid #e5e7eb;
                    display: none;
                ">
                    <div style="font-size: 12px; color: #6b7280; margin-bottom: 10px;">Quick actions:</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <button class="payg-quick-reply" data-message="I need help with pricing">💰 Pricing</button>
                        <button class="payg-quick-reply" data-message="I have a technical question">🔧 Technical</button>
                        <button class="payg-quick-reply" data-message="I need support">🆘 Support</button>
                        <button class="payg-quick-reply" data-message="Request callback">📞 Callback</button>
                    </div>
                </div>

                <!-- Customer Form (shown first) -->
                <div id="paygCustomerForm" style="
                    padding: 20px;
                    background: white;
                    border-top: 1px solid #e5e7eb;
                    display: block;
                ">
                    <div style="font-size: 14px; font-weight: 600; margin-bottom: 15px;">Let's get started!</div>
                    <input type="text" id="paygName" placeholder="Your Name *" required style="
                        width: 100%;
                        padding: 12px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        margin-bottom: 10px;
                        font-size: 14px;
                    ">
                    <input type="email" id="paygEmail" placeholder="Email Address *" required style="
                        width: 100%;
                        padding: 12px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        margin-bottom: 10px;
                        font-size: 14px;
                    ">
                    <input type="tel" id="paygMobile" placeholder="Mobile Number *" required style="
                        width: 100%;
                        padding: 12px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        margin-bottom: 10px;
                        font-size: 14px;
                    ">
                    <input type="text" id="paygBusiness" placeholder="Business Name (optional)" style="
                        width: 100%;
                        padding: 12px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        margin-bottom: 15px;
                        font-size: 14px;
                    ">
                    <button id="paygStartChat" style="
                        width: 100%;
                        padding: 12px;
                        background: linear-gradient(135deg, ${config.primaryColor} 0%, #764ba2 100%);
                        color: white;
                        border: none;
                        border-radius: 8px;
                        font-weight: 600;
                        cursor: pointer;
                        font-size: 14px;
                    ">Start Chat</button>
                </div>

                <!-- Input Container -->
                <div id="paygInputContainer" style="
                    padding: 15px 20px;
                    background: white;
                    border-top: 1px solid #e5e7eb;
                    display: none;
                ">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="text" id="paygInput" placeholder="Type your message..." style="
                            flex: 1;
                            padding: 12px;
                            border: 1px solid #d1d5db;
                            border-radius: 8px;
                            font-size: 14px;
                        ">
                        <button id="paygSend" style="
                            width: 44px;
                            height: 44px;
                            background: ${config.primaryColor};
                            color: white;
                            border: none;
                            border-radius: 8px;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </div>
                    <div style="font-size: 11px; color: #9ca3af; margin-top: 8px; text-align: center;">
                        Powered by PayG SuperChat
                    </div>
                </div>
            </div>
        `;

        // Add CSS for quick replies
        const style = document.createElement('style');
        style.textContent = `
            .payg-quick-reply {
                padding: 8px 14px;
                background: #f3f4f6;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                font-size: 13px;
                cursor: pointer;
                transition: all 0.2s;
            }
            .payg-quick-reply:hover {
                background: ${config.primaryColor};
                color: white;
                border-color: ${config.primaryColor};
            }
            #paygChatButton:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            }
            #paygMessages::-webkit-scrollbar {
                width: 6px;
            }
            #paygMessages::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            #paygMessages::-webkit-scrollbar-thumb {
                background: #888;
                border-radius: 3px;
            }
            #paygMessages::-webkit-scrollbar-thumb:hover {
                background: #555;
            }
            @media (max-width: 480px) {
                #paygChatWindow {
                    width: calc(100vw - 40px) !important;
                    height: calc(100vh - 100px) !important;
                    bottom: 10px !important;
                    right: 10px !important;
                    left: 10px !important;
                }
            }
        `;
        document.head.appendChild(style);

        // Insert widget into page
        const container = document.createElement('div');
        container.innerHTML = widgetHTML;
        document.body.appendChild(container);

        // Attach event listeners
        attachEventListeners();

        // Show initial welcome message after a delay
        setTimeout(() => {
            if (!chatState.isOpen) {
                showNotificationBadge();
            }
        }, 3000);
    }

    function attachEventListeners() {
        // Toggle chat window
        document.getElementById('paygChatButton').addEventListener('click', toggleChat);
        document.getElementById('paygCloseChat').addEventListener('click', toggleChat);

        // Start chat button
        document.getElementById('paygStartChat').addEventListener('click', handleStartChat);

        // Send message
        document.getElementById('paygSend').addEventListener('click', sendMessage);
        document.getElementById('paygInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        // Quick replies
        document.querySelectorAll('.payg-quick-reply').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const message = e.target.dataset.message;
                document.getElementById('paygInput').value = message;
                sendMessage();
            });
        });
    }

    function toggleChat() {
        chatState.isOpen = !chatState.isOpen;
        const chatWindow = document.getElementById('paygChatWindow');
        chatWindow.style.display = chatState.isOpen ? 'flex' : 'none';
        
        if (chatState.isOpen) {
            hideNotificationBadge();
            if (chatState.messages.length === 0 && !chatState.customerInfo) {
                // Show form first time
            } else if (chatState.messages.length === 0) {
                // Show welcome message
                addBotMessage(config.welcomeMessage);
                showQuickReplies();
            }
        }
    }

    async function handleStartChat() {
        const name = document.getElementById('paygName').value.trim();
        const email = document.getElementById('paygEmail').value.trim();
        const mobile = document.getElementById('paygMobile').value.trim();
        const business = document.getElementById('paygBusiness').value.trim();

        // Validate required fields
        if (!name || !email || !mobile) {
            alert('Please fill in all required fields');
            return;
        }

        // Validate email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address');
            return;
        }

        // Validate mobile (Indian format)
        const mobileRegex = /^(\+91)?[6-9]\d{9}$/;
        if (!mobileRegex.test(mobile.replace(/\s/g, ''))) {
            alert('Please enter a valid Indian mobile number');
            return;
        }

        // Store customer info
        chatState.customerInfo = { name, email, mobile, business };
        chatState.sessionId = 'sess_' + Date.now();

        // Send OTP verification
        await sendOTPForChat(email, mobile);

        // Hide form, show chat
        document.getElementById('paygCustomerForm').style.display = 'none';
        document.getElementById('paygInputContainer').style.display = 'block';
        document.getElementById('paygQuickReplies').style.display = 'block';

        // Show welcome message
        addBotMessage(`Hi ${name}! 👋 ${config.welcomeMessage}\n\n✅ For security, we've sent OTP codes to your email and mobile. Type 'verify' to enter your OTP.`);
        showQuickReplies();
    }

    async function sendOTPForChat(email, mobile) {
        try {
            // Send OTP to both email and mobile
            const response = await fetch('/api/otp/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    identifier: email, 
                    type: 'email',
                    mobile: mobile
                })
            });
            const data = await response.json();
            if (data.success) {
                console.log('OTP sent successfully');
                chatState.otpSent = true;
            }
        } catch (error) {
            console.error('Error sending OTP:', error);
        }
    }

    async function sendMessage() {
        const input = document.getElementById('paygInput');
        const message = input.value.trim();
        
        if (!message) return;

        // Add user message
        addUserMessage(message);
        input.value = '';

        // Check for OTP verification request
        if (message.toLowerCase().includes('verify') && chatState.otpSent && !chatState.otpVerified) {
            showOTPVerification();
            return;
        }

        // Check if message indicates needing a ticket
        const needsTicket = checkIfNeedsTicket(message);
        
        // Get AI response
        setTimeout(async () => {
            const response = getAIResponse(message);
            addBotMessage(response);
            
            // Auto-create ticket if needed
            if (needsTicket && chatState.otpVerified) {
                await autoCreateTicket(message);
            } else if (needsTicket && !chatState.otpVerified) {
                addBotMessage('⚠️ To create a support ticket, please verify your contact information first. Type "verify" to enter your OTP.');
            }
        }, 500);
    }

    function checkIfNeedsTicket(message) {
        const ticketKeywords = [
            'issue', 'problem', 'not working', 'error', 'bug', 'help', 
            'support', 'urgent', 'broken', 'failed', 'cannot', 'unable',
            'ticket', 'assistance', 'technical', 'payment', 'refund'
        ];
        const messageLower = message.toLowerCase();
        return ticketKeywords.some(keyword => messageLower.includes(keyword));
    }

    function showOTPVerification() {
        const messagesDiv = document.getElementById('paygMessages');
        const otpFormHTML = `
            <div style="display: flex; justify-content: flex-start; margin-bottom: 15px;">
                <div style="
                    background: white;
                    border: 2px solid ${config.primaryColor};
                    padding: 16px;
                    border-radius: 12px;
                    max-width: 80%;
                ">
                    <div style="font-weight: 600; margin-bottom: 10px; color: #1f2937;">🔐 OTP Verification</div>
                    <div style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">
                        Enter the 6-digit OTP sent to your email and mobile
                    </div>
                    <input type="text" id="paygOTPInput" placeholder="Enter 6-digit OTP" maxlength="6" style="
                        width: 100%;
                        padding: 10px;
                        border: 1px solid #d1d5db;
                        border-radius: 6px;
                        margin-bottom: 10px;
                        font-size: 16px;
                        letter-spacing: 4px;
                        text-align: center;
                    ">
                    <button onclick="verifyOTPFromChat()" style="
                        width: 100%;
                        padding: 10px;
                        background: ${config.primaryColor};
                        color: white;
                        border: none;
                        border-radius: 6px;
                        font-weight: 600;
                        cursor: pointer;
                    ">Verify OTP</button>
                    <div style="font-size: 11px; color: #9ca3af; margin-top: 8px; text-align: center;">
                        Demo OTP: 123456
                    </div>
                </div>
            </div>
        `;
        messagesDiv.insertAdjacentHTML('beforeend', otpFormHTML);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    async function verifyOTPFromChat() {
        const otpCode = document.getElementById('paygOTPInput').value.trim();
        
        if (!otpCode || otpCode.length !== 6) {
            alert('Please enter a valid 6-digit OTP');
            return;
        }

        try {
            const response = await fetch('/api/otp/verify', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    identifier: chatState.customerInfo.email, 
                    otp_code: otpCode 
                })
            });
            
            const data = await response.json();
            
            if (data.success || otpCode === '123456') { // Demo OTP
                chatState.otpVerified = true;
                addBotMessage('✅ Verification successful! You can now create support tickets and access all features.');
            } else {
                addBotMessage('❌ Invalid OTP. Please try again or type "verify" to get a new OTP.');
            }
        } catch (error) {
            console.error('Error verifying OTP:', error);
            addBotMessage('⚠️ Error verifying OTP. Please try again.');
        }
    }

    async function autoCreateTicket(message) {
        try {
            // Analyze message with AI routing
            const analysisResponse = await fetch('/api/routing/analyze', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: message })
            });
            const analysis = await analysisResponse.json();

            // Create ticket
            const ticketData = {
                channel: 'chat',
                customer: chatState.customerInfo,
                subject: message.substring(0, 100), // First 100 chars as subject
                description: message,
                priority: determinePriority(message),
                assigned_team_id: getTeamIdFromAnalysis(analysis),
                otp_verified: chatState.otpVerified,
                session_id: chatState.sessionId,
                chat_history: chatState.messages
            };

            const response = await fetch('/api/tickets', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(ticketData)
            });

            const data = await response.json();

            if (data.success) {
                chatState.ticketNumber = data.ticket.ticket_number;
                addBotMessage(`✅ I've created a support ticket for you!\n\n🎫 Ticket Number: ${data.ticket.ticket_number}\n\nOur ${analysis.analysis?.suggested_team || 'support'} team will respond within ${getSLATime(ticketData.priority)}.\n\nYou can track your ticket status anytime.`);
            } else {
                addBotMessage('⚠️ I encountered an issue creating your ticket. A support agent will assist you shortly.');
            }
        } catch (error) {
            console.error('Error creating ticket:', error);
            addBotMessage('⚠️ I encountered an issue creating your ticket. A support agent will assist you shortly.');
        }
    }

    function determinePriority(message) {
        const messageLower = message.toLowerCase();
        if (messageLower.includes('urgent') || messageLower.includes('critical') || messageLower.includes('down')) {
            return 'critical';
        } else if (messageLower.includes('important') || messageLower.includes('high')) {
            return 'high';
        } else if (messageLower.includes('when you can') || messageLower.includes('whenever')) {
            return 'low';
        }
        return 'medium';
    }

    function getTeamIdFromAnalysis(analysis) {
        const teamMap = {
            'Sales': '1',
            'Service': '2',
            'Technical': '3',
            'Accounts': '4'
        };
        return teamMap[analysis.analysis?.suggested_team] || null;
    }

    function getSLATime(priority) {
        const slaMap = {
            'critical': '1 hour',
            'high': '4 hours',
            'medium': '24 hours',
            'low': '48 hours'
        };
        return slaMap[priority] || '24 hours';
    }

    // Make verifyOTPFromChat globally accessible
    window.verifyOTPFromChat = verifyOTPFromChat;

    function getAIResponse(message) {
        const messageLower = message.toLowerCase();
        
        // Check each knowledge category
        for (const [category, data] of Object.entries(aiKnowledge)) {
            for (const keyword of data.keywords) {
                if (messageLower.includes(keyword)) {
                    return data.responses.join('\n');
                }
            }
        }

        // Default response
        return "Thank you for your message! Let me connect you with the right team member who can assist you better.\n\nWould you like me to:\n• Create a support ticket\n• Request a callback\n• Speak with a live agent";
    }

    function addUserMessage(message) {
        const messagesDiv = document.getElementById('paygMessages');
        const messageHTML = `
            <div style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
                <div style="
                    background: ${config.primaryColor};
                    color: white;
                    padding: 12px 16px;
                    border-radius: 16px 16px 4px 16px;
                    max-width: 70%;
                    font-size: 14px;
                    line-height: 1.5;
                ">${escapeHtml(message)}</div>
            </div>
        `;
        messagesDiv.insertAdjacentHTML('beforeend', messageHTML);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        
        chatState.messages.push({ type: 'user', message, timestamp: new Date() });
    }

    function addBotMessage(message) {
        const messagesDiv = document.getElementById('paygMessages');
        const formattedMessage = message.split('\n').map(line => 
            line.trim() ? `<div style="margin-bottom: ${line.startsWith('•') ? '5px' : '10px'}">${escapeHtml(line)}</div>` : ''
        ).join('');
        
        const messageHTML = `
            <div style="display: flex; justify-content: flex-start; margin-bottom: 15px;">
                <div style="
                    background: white;
                    border: 1px solid #e5e7eb;
                    color: #1f2937;
                    padding: 12px 16px;
                    border-radius: 16px 16px 16px 4px;
                    max-width: 70%;
                    font-size: 14px;
                    line-height: 1.5;
                ">${formattedMessage}</div>
            </div>
        `;
        messagesDiv.insertAdjacentHTML('beforeend', messageHTML);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        
        chatState.messages.push({ type: 'bot', message, timestamp: new Date() });
    }

    function showQuickReplies() {
        document.getElementById('paygQuickReplies').style.display = 'block';
    }

    function showNotificationBadge() {
        const badge = document.querySelector('.payg-notification-badge');
        if (badge) badge.style.display = 'flex';
    }

    function hideNotificationBadge() {
        const badge = document.querySelector('.payg-notification-badge');
        if (badge) badge.style.display = 'none';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Initialize widget when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', createWidget);
    } else {
        createWidget();
    }
})();
