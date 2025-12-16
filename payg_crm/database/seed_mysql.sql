-- PayG CRM - MySQL Seed Data
-- Sample data for testing and initial setup

-- --------------------------------------------------------
-- Insert default admin user
-- --------------------------------------------------------
INSERT INTO `users` (`email`, `password_hash`, `user_type`, `is_active`) VALUES
('admin@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);
-- Password: password123

-- --------------------------------------------------------
-- Insert departments
-- --------------------------------------------------------
INSERT INTO `departments` (`name`, `code`, `description`, `working_hours`, `is_24x7`, `is_active`) VALUES
('Sales Department', 'SALES', 'Handles all sales inquiries and leads', '09:00-18:00 Mon-Fri', 0, 1),
('Customer Service', 'SERVICE', 'General customer support and inquiries', '08:00-20:00 Mon-Fri, 10:00-18:00 Sat', 0, 1),
('Technical Support', 'TECH', 'Technical issues and troubleshooting', '24/7', 1, 1),
('Accounts & Billing', 'ACCOUNTS', 'Billing, invoices, and payment queries', '09:30-17:30 Mon-Fri', 0, 1);

-- --------------------------------------------------------
-- Insert department admin users
-- --------------------------------------------------------
INSERT INTO `users` (`email`, `password_hash`, `user_type`, `is_active`) VALUES
('dept.sales@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 1),
('dept.service@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 1),
('dept.tech@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 1),
('dept.accounts@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 1);

-- Update department heads
UPDATE `departments` SET `department_head_id` = 2 WHERE `code` = 'SALES';
UPDATE `departments` SET `department_head_id` = 3 WHERE `code` = 'SERVICE';
UPDATE `departments` SET `department_head_id` = 4 WHERE `code` = 'TECH';
UPDATE `departments` SET `department_head_id` = 5 WHERE `code` = 'ACCOUNTS';

-- --------------------------------------------------------
-- Insert employee users
-- --------------------------------------------------------
INSERT INTO `users` (`email`, `password_hash`, `user_type`, `is_active`) VALUES
('sarah.williams@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 1),
('raj.sharma@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 1),
('priya.patel@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 1),
('amit.kumar@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 1);

-- --------------------------------------------------------
-- Insert employees
-- --------------------------------------------------------
INSERT INTO `employees` (`user_id`, `employee_code`, `full_name`, `role`, `designation`, `primary_department_id`, `phone`, `status`) VALUES
(6, 'EMP005', 'Sarah Williams', 'agent', 'Sales Executive', 1, '+919876543210', 'active'),
(7, 'EMP006', 'Raj Sharma', 'agent', 'Technical Support Engineer', 3, '+919876543211', 'active'),
(8, 'EMP007', 'Priya Patel', 'agent', 'Customer Service Representative', 2, '+919876543212', 'active'),
(9, 'EMP008', 'Amit Kumar', 'agent', 'Billing Specialist', 4, '+919876543213', 'active');

-- --------------------------------------------------------
-- Insert ticket types
-- --------------------------------------------------------
INSERT INTO `ticket_types` (`name`, `code`, `description`, `is_active`) VALUES
('Product Inquiry', 'PRODUCT', 'Questions about products and services', 1),
('Technical Issue', 'TECHNICAL', 'Technical problems and bugs', 1),
('Billing Query', 'BILLING', 'Billing, payments, and invoices', 1),
('Account Management', 'ACCOUNT', 'Account settings and profile', 1),
('General Support', 'GENERAL', 'General customer support', 1);

-- --------------------------------------------------------
-- Insert SLA policies
-- --------------------------------------------------------
INSERT INTO `sla_policies` (`name`, `department_id`, `ticket_type_id`, `priority`, `response_time`, `resolution_time`, `business_hours_only`, `is_active`) VALUES
-- Sales Department
('Sales - Critical', 1, 1, 'critical', 15, 120, 1, 1),
('Sales - High', 1, 1, 'high', 30, 240, 1, 1),
('Sales - Medium', 1, 1, 'medium', 60, 480, 1, 1),
('Sales - Low', 1, 1, 'low', 240, 1440, 1, 1),

-- Technical Support
('Tech - Critical', 3, 2, 'critical', 15, 240, 0, 1),
('Tech - High', 3, 2, 'high', 30, 480, 0, 1),
('Tech - Medium', 3, 2, 'medium', 60, 720, 0, 1),
('Tech - Low', 3, 2, 'low', 120, 1440, 0, 1),

-- Billing
('Billing - Critical', 4, 3, 'critical', 30, 180, 1, 1),
('Billing - High', 4, 3, 'high', 60, 360, 1, 1),
('Billing - Medium', 4, 3, 'medium', 120, 480, 1, 1),
('Billing - Low', 4, 3, 'low', 240, 960, 1, 1),

-- Customer Service
('Service - Critical', 2, 5, 'critical', 20, 180, 1, 1),
('Service - High', 2, 5, 'high', 45, 360, 1, 1),
('Service - Medium', 2, 5, 'medium', 90, 480, 1, 1),
('Service - Low', 2, 5, 'low', 180, 720, 1, 1);

-- --------------------------------------------------------
-- Insert escalation rules
-- --------------------------------------------------------
INSERT INTO `escalation_rules` (`name`, `department_id`, `ticket_type_id`, `trigger_type`, `escalation_level`, `escalate_after_minutes`, `escalate_to_role`, `notification_channels`, `is_active`) VALUES
-- Level 1: Agent to Manager
('Tech - L1 SLA Breach', 3, 2, 'sla_breach', 1, 0, 'manager', 'email', 1),
('Sales - L1 No Response', 1, 1, 'no_response', 1, 120, 'manager', 'email', 1),
('Billing - L1 SLA Breach', 4, 3, 'sla_breach', 1, 0, 'manager', 'email', 1),

-- Level 2: Manager to Department Head
('Tech - L2 Critical', 3, 2, 'sla_breach', 2, 60, 'department_head', 'email', 1),
('Sales - L2 High Priority', 1, 1, 'no_response', 2, 180, 'department_head', 'email', 1),

-- Level 3: Department Head to Admin
('Tech - L3 Escalation', 3, 2, 'sla_breach', 3, 120, 'admin', 'email', 1),
('Billing - L3 Escalation', 4, 3, 'sla_breach', 3, 240, 'admin', 'email', 1);

-- --------------------------------------------------------
-- Insert sample clients
-- --------------------------------------------------------
INSERT INTO `clients` (`customer_name`, `customer_mobile`, `customer_email`, `company_name`, `is_active`) VALUES
('Merchant A', '+919876500001', 'merchanta@example.com', 'ABC Trading Pvt Ltd', 1),
('Merchant B', '+919876500002', 'merchantb@example.com', 'XYZ Enterprises', 1),
('Merchant C', '+919876500003', 'merchantc@example.com', 'Best Shop', 1),
('Merchant D', '+919876500004', 'merchantd@example.com', 'Super Store', 1);

-- --------------------------------------------------------
-- Insert sample tickets
-- --------------------------------------------------------
INSERT INTO `tickets` (`ticket_number`, `customer_id`, `customer_name`, `customer_mobile`, `customer_email`, `channel`, `type_id`, `department_id`, `subject`, `description`, `priority`, `status`, `response_due_at`, `resolution_due_at`) VALUES
('TKT-2025-0001', 1, 'Merchant A', '+919876500001', 'merchanta@example.com', 'web', 1, 1, 'Product demo request', 'Want to see demo of payment gateway', 'high', 'open', DATE_ADD(NOW(), INTERVAL 30 MINUTE), DATE_ADD(NOW(), INTERVAL 4 HOUR)),
('TKT-2025-0002', 2, 'Merchant B', '+919876500002', 'merchantb@example.com', 'whatsapp', 2, 3, 'Payment not processing', 'Customers unable to complete payment', 'critical', 'open', DATE_ADD(NOW(), INTERVAL 15 MINUTE), DATE_ADD(NOW(), INTERVAL 4 HOUR)),
('TKT-2025-0003', 3, 'Merchant C', '+919876500003', 'merchantc@example.com', 'email', 5, 2, 'How to update profile?', 'Need help updating merchant profile', 'medium', 'open', DATE_ADD(NOW(), INTERVAL 90 MINUTE), DATE_ADD(NOW(), INTERVAL 8 HOUR)),
('TKT-2025-0004', 4, 'Merchant D', '+919876500004', 'merchantd@example.com', 'web', 3, 4, 'Invoice query', 'Question about last month invoice', 'low', 'open', DATE_ADD(NOW(), INTERVAL 2 HOUR), DATE_ADD(NOW(), INTERVAL 16 HOUR));

-- --------------------------------------------------------
-- Insert sample knowledge base articles
-- --------------------------------------------------------
INSERT INTO `kb_articles` (`title`, `slug`, `content`, `excerpt`, `category`, `tags`, `author_id`, `views`, `status`, `published_at`) VALUES
('How to Reset Your Password', 'how-to-reset-password', 
'# How to Reset Your Password

If you''ve forgotten your password, follow these simple steps:

1. Go to the login page
2. Click on "Forgot Password?"
3. Enter your registered email address
4. Check your email for reset link
5. Click the link and create new password

**Note:** Reset links expire in 1 hour for security.', 
'Learn how to reset your account password in simple steps',
'Account Management', 'password, reset, login', 1, 150, 'published', NOW()),

('Understanding Your Bill', 'understanding-your-bill',
'# Understanding Your Bill

Your PayG bill includes:

## Transaction Charges
- Payment gateway fees: 2% per transaction
- Minimum: ₹2 per transaction

## Settlement Information
- T+1 settlement cycle
- Automatic to your bank account

## How to Download
1. Login to dashboard
2. Go to Billing section
3. Select month
4. Click Download PDF',
'Complete guide to understanding your PayG billing statement',
'Billing', 'bill, invoice, charges', 1, 200, 'published', NOW()),

('Troubleshooting Connection Issues', 'troubleshooting-connection',
'# Troubleshooting Connection Issues

If you''re experiencing connection problems:

## Check API Status
Visit status.payg.in

## Common Solutions
1. Verify API credentials
2. Check firewall settings
3. Ensure HTTPS enabled
4. Review error logs

## Still Having Issues?
Contact technical support with:
- Error message
- Timestamp
- API endpoint used',
'Fix common connection and integration issues',
'Technical', 'connection, troubleshoot, technical', 1, 180, 'published', NOW());
