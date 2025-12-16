-- PayG SuperChat CRM Seed Data for MySQL
-- Sample data for testing all 27 screens

-- ============================================
-- INSERT TEAMS
-- ============================================

INSERT INTO teams (name, description, email) VALUES 
  ('Sales', 'Sales team handling all sales inquiries and new customer acquisition', 'sales@payg.in'),
  ('Service', 'Customer service team handling support requests and service inquiries', 'CSD@payg.in'),
  ('Technical', 'Technical support team handling technical issues and troubleshooting', 'tech@payg.in'),
  ('Accounts', 'Accounts and Reconciliation team handling transaction related inquiries', 'Care@payg.in');

-- ============================================
-- INSERT SAMPLE AGENTS (password: admin123 for all)
-- ============================================

-- Admin user (password: admin123)
INSERT INTO agents (email, name, password_hash, role, team_id, status) VALUES 
  ('admin@payg.in', 'System Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, 'online');

-- Sales agents
INSERT INTO agents (email, name, password_hash, role, team_id, status) VALUES 
  ('sales1@payg.in', 'Rajesh Kumar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 1, 'online'),
  ('sales2@payg.in', 'Priya Sharma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 1, 'online');

-- Service agents
INSERT INTO agents (email, name, password_hash, role, team_id, status) VALUES 
  ('service1@payg.in', 'Amit Patel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 2, 'online'),
  ('service2@payg.in', 'Neha Singh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 2, 'online');

-- Technical agents
INSERT INTO agents (email, name, password_hash, role, team_id, status) VALUES 
  ('tech1@payg.in', 'Vikram Reddy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 3, 'online'),
  ('tech2@payg.in', 'Anjali Gupta', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 3, 'online');

-- Accounts agents
INSERT INTO agents (email, name, password_hash, role, team_id, status) VALUES 
  ('accounts1@payg.in', 'Suresh Iyer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 4, 'online'),
  ('accounts2@payg.in', 'Kavita Desai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 4, 'online');

-- ============================================
-- INSERT SAMPLE CUSTOMERS
-- ============================================

INSERT INTO customers (name, email, mobile, business_name, website, email_verified, mobile_verified, customer_type) VALUES 
  ('Rahul Verma', 'rahul.verma@example.com', '+919876543210', 'Verma Enterprises', 'https://vermaenterprises.com', 1, 1, 'business'),
  ('Sita Reddy', 'sita.reddy@example.com', '+919876543211', 'Reddy Solutions', 'https://reddysolutions.com', 1, 1, 'business'),
  ('Arjun Nair', 'arjun.nair@example.com', '+919876543212', NULL, NULL, 1, 0, 'individual'),
  ('Deepa Joshi', 'deepa.joshi@example.com', '+919876543213', 'Joshi Consultancy', 'https://joshiconsult.com', 0, 1, 'business'),
  ('Krishna Menon', 'krishna.menon@example.com', '+919876543214', NULL, NULL, 1, 1, 'individual');

-- ============================================
-- INSERT SLA POLICIES
-- ============================================

INSERT INTO sla_policies (name, inquiry_type, priority, first_response_time, resolution_time) VALUES 
  ('Critical Sales', 'sales', 'critical', 5, 60),
  ('Critical Service', 'service', 'critical', 5, 60),
  ('Critical Technical', 'technical', 'critical', 10, 120),
  ('Critical Transaction', 'transaction', 'critical', 5, 60),
  ('High Priority Sales', 'sales', 'high', 15, 240),
  ('High Priority Service', 'service', 'high', 15, 240),
  ('High Priority Technical', 'technical', 'high', 30, 480),
  ('High Priority Transaction', 'transaction', 'high', 15, 240),
  ('Medium Priority Sales', 'sales', 'medium', 30, 480),
  ('Medium Priority Service', 'service', 'medium', 30, 480),
  ('Medium Priority Technical', 'technical', 'medium', 60, 960),
  ('Medium Priority Transaction', 'transaction', 'medium', 30, 480),
  ('Low Priority All', 'sales', 'low', 120, 1440),
  ('Callback Request', 'callback', 'medium', 30, 480);

-- ============================================
-- INSERT ROUTING RULES
-- ============================================

-- Sales routing rules
INSERT INTO routing_rules (channel, keywords, inquiry_type, team_id, priority, confidence_threshold) VALUES 
  ('chat', '["price", "pricing", "cost", "buy", "purchase", "plan", "subscription", "demo", "trial"]', 'sales', 1, 10, 0.70),
  ('email', '["price", "pricing", "cost", "buy", "purchase", "plan", "subscription", "demo", "trial"]', 'sales', 1, 10, 0.70);

-- Service routing rules
INSERT INTO routing_rules (channel, keywords, inquiry_type, team_id, priority, confidence_threshold) VALUES 
  ('chat', '["help", "support", "issue", "problem", "not working", "inquiry", "question", "how to"]', 'service', 2, 9, 0.70),
  ('email', '["help", "support", "issue", "problem", "not working", "inquiry", "question", "how to"]', 'service', 2, 9, 0.70);

-- Technical routing rules
INSERT INTO routing_rules (channel, keywords, inquiry_type, team_id, priority, confidence_threshold) VALUES 
  ('chat', '["error", "bug", "technical", "integration", "api", "code", "developer", "crash", "down"]', 'technical', 3, 8, 0.75),
  ('email', '["error", "bug", "technical", "integration", "api", "code", "developer", "crash", "down"]', 'technical', 3, 8, 0.75);

-- Transaction/Accounts routing rules
INSERT INTO routing_rules (channel, keywords, inquiry_type, team_id, priority, confidence_threshold) VALUES 
  ('chat', '["payment", "transaction", "refund", "invoice", "billing", "charge", "account", "reconciliation", "settlement"]', 'transaction', 4, 10, 0.70),
  ('email', '["payment", "transaction", "refund", "invoice", "billing", "charge", "account", "reconciliation", "settlement"]', 'transaction', 4, 10, 0.70);

-- ============================================
-- INSERT KNOWLEDGE BASE CATEGORIES
-- ============================================

INSERT INTO kb_categories (name, description, sort_order) VALUES 
  ('Getting Started', 'Basic information for new users', 1),
  ('Account Management', 'Information about managing your account', 2),
  ('Payments & Billing', 'Payment methods, billing, and invoices', 3),
  ('Technical Documentation', 'Technical guides and API documentation', 4),
  ('Troubleshooting', 'Common issues and solutions', 5),
  ('FAQs', 'Frequently asked questions', 6);

-- ============================================
-- INSERT SAMPLE KB ARTICLES
-- ============================================

INSERT INTO kb_articles (category_id, title, content, keywords, is_published, created_by) VALUES 
  (1, 'How to Get Started with PayG', 'Welcome to PayG! This guide will help you get started with our platform. First, create your account by visiting our registration page...', 'getting started, welcome, onboarding', 1, 1),
  (2, 'How to Update Your Profile', 'Learn how to update your profile information including name, email, and contact details. Navigate to Settings > Profile and click Edit...', 'profile, update, account settings', 1, 1),
  (3, 'Payment Methods Supported', 'PayG supports multiple payment methods including UPI, credit cards, debit cards, net banking, and digital wallets...', 'payment, methods, upi, cards', 1, 1),
  (4, 'API Integration Guide', 'Complete guide for integrating PayG APIs into your application. Start by obtaining your API keys from the dashboard...', 'api, integration, developer, technical', 1, 1),
  (5, 'Troubleshooting Payment Failures', 'If you are experiencing payment failures, here are common causes and solutions: 1) Insufficient balance 2) Incorrect card details 3) Network issues...', 'payment failed, troubleshooting, error', 1, 1),
  (6, 'What is PayG?', 'PayG is a comprehensive payment gateway solution that enables businesses to accept payments online securely and efficiently...', 'faq, about, what is', 1, 1);

-- ============================================
-- INSERT RESPONSE TEMPLATES
-- ============================================

-- Chat templates
INSERT INTO response_templates (name, category, content, team_id, created_by) VALUES 
  ('Welcome Message', 'chat', 'Hello! Welcome to PayG support. How can I assist you today?', NULL, 1),
  ('Callback Scheduled', 'chat', 'Thank you! Your callback has been scheduled. One of our representatives will call you shortly.', NULL, 1),
  ('Ticket Created', 'chat', 'Your ticket has been created. We will get back to you soon.', NULL, 1);

-- Email templates
INSERT INTO response_templates (name, category, subject, content, team_id, created_by) VALUES 
  ('Auto Acknowledgment', 'email', 'Your inquiry has been received', 
   'Dear Customer,\n\nThank you for contacting PayG Support. We have received your inquiry and will respond within 24 hours.\n\nBest regards,\nPayG Support Team', 
   NULL, 1),
  ('Issue Resolved', 'email', 'Your issue has been resolved',
   'Dear Customer,\n\nWe are pleased to inform you that your issue has been resolved.\n\nIf you have any further questions, please contact us.\n\nBest regards,\nPayG Support Team',
   NULL, 1);

-- ============================================
-- INSERT SYSTEM SETTINGS
-- ============================================

INSERT INTO system_settings (setting_key, setting_value, description) VALUES 
  ('company_name', 'PayG', 'Company name'),
  ('support_email', 'Care@payg.in', 'Primary support email'),
  ('service_email', 'CSD@payg.in', 'Service desk email'),
  ('helpline_number', '1600XXX', 'Primary helpline number as per RBI mandate'),
  ('whatsapp_number', '+919876543200', 'WhatsApp business number'),
  ('business_hours_start', '09:00', 'Business hours start time'),
  ('business_hours_end', '18:00', 'Business hours end time'),
  ('timezone', 'Asia/Kolkata', 'System timezone'),
  ('otp_expiry_minutes', '10', 'OTP expiration time in minutes'),
  ('default_sla_hours', '24', 'Default SLA in hours'),
  ('max_file_upload_mb', '10', 'Maximum file upload size in MB'),
  ('enable_whatsapp', '1', 'Enable WhatsApp integration'),
  ('ai_routing_enabled', '1', 'Enable AI-powered intelligent routing');

-- ============================================
-- INSERT BUSINESS HOURS
-- ============================================

-- Monday to Friday: 9 AM to 6 PM
INSERT INTO business_hours (day_of_week, start_time, end_time, is_active) VALUES 
  (1, '09:00:00', '18:00:00', 1), -- Monday
  (2, '09:00:00', '18:00:00', 1), -- Tuesday
  (3, '09:00:00', '18:00:00', 1), -- Wednesday
  (4, '09:00:00', '18:00:00', 1), -- Thursday
  (5, '09:00:00', '18:00:00', 1), -- Friday
  (6, '10:00:00', '14:00:00', 1); -- Saturday

-- ============================================
-- INSERT SAMPLE TICKETS
-- ============================================

INSERT INTO tickets (ticket_number, customer_id, channel, inquiry_type, subject, description, priority, status, team_id, assigned_to) VALUES 
  ('TKT-2025-0001', 1, 'chat', 'sales', 'Pricing inquiry', 'Customer wants to know about enterprise pricing plans', 'high', 'open', 1, 2),
  ('TKT-2025-0002', 2, 'email', 'service', 'Account access issue', 'Customer unable to login to their account', 'medium', 'assigned', 2, 4),
  ('TKT-2025-0003', 3, 'whatsapp_chat', 'technical', 'API integration error', 'Getting 500 error on API endpoint', 'high', 'in_progress', 3, 6),
  ('TKT-2025-0004', 4, 'call', 'transaction', 'Payment not reflected', 'Payment made but not showing in account', 'critical', 'open', 4, 8),
  ('TKT-2025-0005', 5, 'chat', 'callback', 'Request callback', 'Customer requested callback for product demo', 'medium', 'open', 1, 2);
