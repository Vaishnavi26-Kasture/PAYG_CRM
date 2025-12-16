-- ============================================
-- PayG SuperChat CRM - Enhanced Seed Data V2
-- Sample data for multi-user system with departments
-- ============================================

-- ============================================
-- DEPARTMENTS
-- ============================================

INSERT INTO departments (name, code, description, email, phone, working_hours, is_active) VALUES
('Sales Department', 'SALES', 'Handles all sales inquiries and lead conversion', 'sales@payg.in', '1600-XXX-001', 
 '{"monday": {"start": "09:00", "end": "18:00"}, "tuesday": {"start": "09:00", "end": "18:00"}, "wednesday": {"start": "09:00", "end": "18:00"}, "thursday": {"start": "09:00", "end": "18:00"}, "friday": {"start": "09:00", "end": "18:00"}, "saturday": {"start": "10:00", "end": "14:00"}}', 
 1),
('Customer Service', 'SERVICE', 'Customer support and issue resolution', 'service@payg.in', '1600-XXX-002', 
 '{"monday": {"start": "08:00", "end": "20:00"}, "tuesday": {"start": "08:00", "end": "20:00"}, "wednesday": {"start": "08:00", "end": "20:00"}, "thursday": {"start": "08:00", "end": "20:00"}, "friday": {"start": "08:00", "end": "20:00"}, "saturday": {"start": "09:00", "end": "17:00"}, "sunday": {"start": "10:00", "end": "14:00"}}', 
 1),
('Technical Support', 'TECH', 'Technical issues and API integration support', 'tech@payg.in', '1600-XXX-003', 
 '{"monday": {"start": "09:00", "end": "18:00"}, "tuesday": {"start": "09:00", "end": "18:00"}, "wednesday": {"start": "09:00", "end": "18:00"}, "thursday": {"start": "09:00", "end": "18:00"}, "friday": {"start": "09:00", "end": "18:00"}}', 
 1),
('Accounts & Billing', 'ACCOUNTS', 'Payment, billing, and reconciliation', 'accounts@payg.in', '1600-XXX-004', 
 '{"monday": {"start": "09:30", "end": "17:30"}, "tuesday": {"start": "09:30", "end": "17:30"}, "wednesday": {"start": "09:30", "end": "17:30"}, "thursday": {"start": "09:30", "end": "17:30"}, "friday": {"start": "09:30", "end": "17:30"}}', 
 1);

-- ============================================
-- USERS (Unified table for all user types)
-- ============================================

-- Admin/System Users
INSERT INTO users (email, password_hash, user_type, name, phone, is_active, email_verified) VALUES
('admin@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'System Administrator', '+91-9876543210', 1, 1),
('dept.sales@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 'Sales Department Admin', '+91-9876543211', 1, 1),
('dept.service@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 'Service Department Admin', '+91-9876543212', 1, 1),
('dept.tech@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 'Tech Department Admin', '+91-9876543213', 1, 1),
('dept.accounts@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'department_admin', 'Accounts Department Admin', '+91-9876543214', 1, 1);

-- Employee Users
INSERT INTO users (email, password_hash, user_type, name, phone, is_active, email_verified) VALUES
('sarah.williams@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Sarah Williams', '+91-9876543220', 1, 1),
('mike.johnson@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Mike Johnson', '+91-9876543221', 1, 1),
('raj.sharma@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Raj Sharma', '+91-9876543222', 1, 1),
('priya.patel@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Priya Patel', '+91-9876543223', 1, 1),
('amit.kumar@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Amit Kumar', '+91-9876543224', 1, 1),
('neha.singh@payg.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Neha Singh', '+91-9876543225', 1, 1);

-- Client Users
INSERT INTO users (email, password_hash, user_type, name, phone, is_active, email_verified) VALUES
('john.doe@techcorp.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'John Doe', '+91-9123456780', 1, 1),
('jane.smith@digitalsol.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Jane Smith', '+91-9123456781', 1, 1),
('alex.brown@startup.io', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Alex Brown', '+91-9123456782', 1, 1),
('maria.garcia@enterprise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Maria Garcia', '+91-9123456783', 1, 1),
('david.wilson@consulting.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'David Wilson', '+91-9123456784', 1, 1);

-- ============================================
-- EMPLOYEES
-- ============================================

-- Link users to employees
INSERT INTO employees (user_id, employee_code, designation, role, primary_department_id, status, hire_date, skills, max_concurrent_tickets) VALUES
(1, 'EMP001', 'System Administrator', 'admin', NULL, 'online', '2024-01-01', '["admin", "system_management"]', 50),
(6, 'EMP006', 'Senior Sales Executive', 'supervisor', 1, 'online', '2024-02-01', '["sales", "lead_conversion", "negotiation"]', 15),
(7, 'EMP007', 'Customer Support Manager', 'manager', 2, 'online', '2024-02-15', '["customer_service", "issue_resolution", "team_management"]', 20),
(8, 'EMP008', 'Senior Technical Support Engineer', 'supervisor', 3, 'online', '2024-03-01', '["technical_support", "api_integration", "troubleshooting"]', 12),
(9, 'EMP009', 'Accounts Executive', 'agent', 4, 'online', '2024-03-10', '["billing", "payments", "reconciliation"]', 10),
(10, 'EMP010', 'Sales Representative', 'agent', 1, 'online', '2024-04-01', '["sales", "customer_engagement"]', 10),
(11, 'EMP011', 'Customer Support Agent', 'agent', 2, 'busy', '2024-04-15', '["customer_service", "communication"]', 10);

-- Update department heads
UPDATE departments SET department_head_id = 6 WHERE id = 1;
UPDATE departments SET department_head_id = 7 WHERE id = 2;
UPDATE departments SET department_head_id = 8 WHERE id = 3;
UPDATE departments SET department_head_id = 9 WHERE id = 4;

-- Assign employees to departments
INSERT INTO department_employees (department_id, employee_id, role_in_department, can_view_all_tickets, assigned_date, is_active) VALUES
(1, 2, 'supervisor', 1, '2024-02-01', 1),
(1, 6, 'member', 0, '2024-04-01', 1),
(2, 3, 'manager', 1, '2024-02-15', 1),
(2, 7, 'member', 0, '2024-04-15', 1),
(3, 4, 'supervisor', 1, '2024-03-01', 1),
(4, 5, 'member', 0, '2024-03-10', 1);

-- ============================================
-- CLIENTS
-- ============================================

-- Link users to clients
INSERT INTO clients (user_id, client_code, business_name, website, industry, company_size, city, state, country, client_type, tier, status) VALUES
(12, 'CLI001', 'Tech Corp Solutions', 'https://techcorp.com', 'Technology', 'medium', 'Bangalore', 'Karnataka', 'India', 'business', 'premium', 'active'),
(13, 'CLI002', 'Digital Solutions Ltd', 'https://digitalsol.com', 'Digital Marketing', 'small', 'Mumbai', 'Maharashtra', 'India', 'business', 'basic', 'active'),
(14, 'CLI003', 'Startup Innovations', 'https://startup.io', 'Startups', 'small', 'Pune', 'Maharashtra', 'India', 'business', 'free', 'active'),
(15, 'CLI004', 'Enterprise Global Inc', 'https://enterprise.com', 'Consulting', 'large', 'Delhi', 'Delhi', 'India', 'corporate', 'enterprise', 'active'),
(16, 'CLI005', 'Wilson Consulting', 'https://consulting.com', 'Business Consulting', 'medium', 'Chennai', 'Tamil Nadu', 'India', 'business', 'premium', 'active');

-- ============================================
-- TICKET TYPES
-- ============================================

INSERT INTO ticket_types (name, code, description, department_id, default_priority, is_active) VALUES
('Product Inquiry', 'PROD_INQ', 'Questions about products and services', 1, 'medium', 1),
('Technical Issue', 'TECH_ISS', 'Technical problems or errors', 3, 'high', 1),
('Billing Question', 'BILL_QUE', 'Questions about invoices and payments', 4, 'medium', 1),
('Account Issue', 'ACC_ISS', 'Account access or login problems', 2, 'high', 1),
('Feature Request', 'FEAT_REQ', 'Request for new features', 3, 'low', 1),
('Bug Report', 'BUG_REP', 'Software bugs or defects', 3, 'high', 1),
('Refund Request', 'REF_REQ', 'Request for refund or cancellation', 4, 'high', 1),
('General Support', 'GEN_SUP', 'General customer support', 2, 'medium', 1),
('API Integration', 'API_INT', 'API integration support', 3, 'high', 1),
('Payment Failure', 'PAY_FAIL', 'Payment transaction failures', 4, 'critical', 1);

-- ============================================
-- SLA POLICIES (Department + Ticket Type + Priority)
-- ============================================

-- Sales Department SLAs
INSERT INTO sla_policies (name, description, department_id, ticket_type_id, priority, response_time_minutes, response_time_business_hours, resolution_time_minutes, resolution_time_business_hours, enable_escalation, escalation_time_minutes, is_active) VALUES
('Sales - Product Inquiry - Low', 'SLA for low priority product inquiries', 1, 1, 'low', 240, 1, 1440, 1, 1, 1200, 1),
('Sales - Product Inquiry - Medium', 'SLA for medium priority product inquiries', 1, 1, 'medium', 120, 1, 720, 1, 1, 600, 1),
('Sales - Product Inquiry - High', 'SLA for high priority product inquiries', 1, 1, 'high', 60, 1, 240, 1, 1, 180, 1),
('Sales - Product Inquiry - Critical', 'SLA for critical product inquiries', 1, 1, 'critical', 15, 1, 60, 1, 1, 30, 1);

-- Technical Support SLAs
INSERT INTO sla_policies (name, description, department_id, ticket_type_id, priority, response_time_minutes, response_time_business_hours, resolution_time_minutes, resolution_time_business_hours, enable_escalation, escalation_time_minutes, is_active) VALUES
('Tech - Technical Issue - Low', 'SLA for low priority technical issues', 3, 2, 'low', 480, 1, 2880, 1, 1, 2400, 1),
('Tech - Technical Issue - Medium', 'SLA for medium priority technical issues', 3, 2, 'medium', 180, 1, 1440, 1, 1, 1200, 1),
('Tech - Technical Issue - High', 'SLA for high priority technical issues', 3, 2, 'high', 60, 1, 480, 1, 1, 360, 1),
('Tech - Technical Issue - Critical', 'SLA for critical technical issues', 3, 2, 'critical', 15, 1, 120, 1, 1, 60, 1);

-- Accounts Department SLAs
INSERT INTO sla_policies (name, description, department_id, ticket_type_id, priority, response_time_minutes, response_time_minutes_business_hours, resolution_time_minutes, resolution_time_business_hours, enable_escalation, escalation_time_minutes, is_active) VALUES
('Accounts - Billing - Medium', 'SLA for billing questions', 4, 3, 'medium', 120, 1, 720, 1, 1, 600, 1),
('Accounts - Billing - High', 'SLA for urgent billing questions', 4, 3, 'high', 60, 1, 240, 1, 1, 180, 1),
('Accounts - Payment Failure - Critical', 'SLA for payment failures', 4, 10, 'critical', 15, 0, 60, 0, 1, 30, 1),
('Accounts - Refund Request - High', 'SLA for refund requests', 4, 7, 'high', 120, 1, 2880, 1, 1, 2400, 1);

-- Customer Service SLAs
INSERT INTO sla_policies (name, description, department_id, ticket_type_id, priority, response_time_minutes, response_time_business_hours, resolution_time_minutes, resolution_time_business_hours, enable_escalation, escalation_time_minutes, is_active) VALUES
('Service - General Support - Low', 'SLA for low priority general support', 2, 8, 'low', 360, 1, 1440, 1, 1, 1200, 1),
('Service - General Support - Medium', 'SLA for medium priority general support', 2, 8, 'medium', 120, 1, 480, 1, 1, 360, 1),
('Service - General Support - High', 'SLA for high priority general support', 2, 8, 'high', 60, 1, 240, 1, 1, 180, 1),
('Service - Account Issue - High', 'SLA for account access issues', 2, 4, 'high', 30, 1, 120, 1, 1, 90, 1);

-- ============================================
-- ESCALATION RULES
-- ============================================

-- Sales Department Escalations
INSERT INTO escalation_rules (name, department_id, ticket_type_id, priority, trigger_type, trigger_time_minutes, escalation_level, escalate_to_role, notify_employee, notify_client, is_active) VALUES
('Sales - Level 1 Escalation', 1, NULL, NULL, 'no_response', 240, 1, 'supervisor', 1, 0, 1),
('Sales - Level 2 Escalation', 1, NULL, 'high', 'sla_breach', 180, 2, 'manager', 1, 1, 1),
('Sales - Level 3 Escalation', 1, NULL, 'critical', 'sla_breach', 30, 3, 'department_head', 1, 1, 1);

-- Technical Support Escalations
INSERT INTO escalation_rules (name, department_id, ticket_type_id, priority, trigger_type, trigger_time_minutes, escalation_level, escalate_to_role, notify_employee, notify_client, is_active) VALUES
('Tech - Level 1 Escalation', 3, NULL, 'medium', 'no_response', 180, 1, 'supervisor', 1, 0, 1),
('Tech - Level 2 Escalation', 3, NULL, 'high', 'sla_breach', 360, 2, 'manager', 1, 1, 1),
('Tech - Critical Issue Escalation', 3, 2, 'critical', 'sla_breach', 60, 3, 'department_head', 1, 1, 1);

-- Accounts Escalations
INSERT INTO escalation_rules (name, department_id, ticket_type_id, priority, trigger_type, trigger_time_minutes, escalation_level, escalate_to_role, notify_employee, notify_client, is_active) VALUES
('Accounts - Payment Failure Immediate', 4, 10, 'critical', 'sla_breach', 30, 1, 'manager', 1, 1, 1),
('Accounts - Refund Level 1', 4, 7, 'high', 'no_response', 1440, 1, 'supervisor', 1, 0, 1),
('Accounts - Refund Level 2', 4, 7, 'high', 'sla_breach', 2400, 2, 'department_head', 1, 1, 1);

-- Customer Service Escalations
INSERT INTO escalation_rules (name, department_id, ticket_type_id, priority, trigger_type, trigger_time_minutes, escalation_level, escalate_to_role, notify_employee, notify_client, is_active) VALUES
('Service - Level 1 Escalation', 2, NULL, 'medium', 'no_response', 120, 1, 'supervisor', 1, 0, 1),
('Service - Level 2 Escalation', 2, NULL, 'high', 'sla_breach', 180, 2, 'manager', 1, 1, 1),
('Service - Account Issue Critical', 2, 4, 'high', 'sla_breach', 90, 3, 'department_head', 1, 1, 1);

-- ============================================
-- SAMPLE TICKETS
-- ============================================

-- Sample tickets with department assignment
INSERT INTO tickets (ticket_number, client_id, ticket_type_id, channel, subject, description, priority, status, assigned_department_id, assigned_employee_id, created_at) VALUES
('TKT-2025-0001', 1, 2, 'chat', 'API Integration Error', 'Getting 500 error when calling /api/payments endpoint', 'high', 'in_progress', 3, 4, DATE_SUB(NOW(), INTERVAL 2 HOUR)),
('TKT-2025-0002', 2, 8, 'email', 'Need help with dashboard', 'How do I export reports from dashboard?', 'medium', 'assigned', 2, 7, DATE_SUB(NOW(), INTERVAL 5 HOUR)),
('TKT-2025-0003', 3, 10, 'phone', 'Payment not processing', 'Payment gateway shows error on checkout', 'critical', 'open', 4, NULL, DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
('TKT-2025-0004', 4, 1, 'whatsapp_chat', 'Pricing for enterprise plan', 'Want to know pricing for 100+ users', 'low', 'open', 1, NULL, DATE_SUB(NOW(), INTERVAL 1 HOUR)),
('TKT-2025-0005', 5, 7, 'email', 'Refund for unused credits', 'Request refund for 5000 unused credits', 'high', 'pending_internal', 4, 5, DATE_SUB(NOW(), INTERVAL 24 HOUR));

-- ============================================
-- SYSTEM SETTINGS
-- ============================================

INSERT INTO system_settings (setting_key, setting_value, setting_type, category, description, is_editable) VALUES
('business_hours_start', '09:00', 'string', 'sla', 'Default business hours start time', 1),
('business_hours_end', '18:00', 'string', 'sla', 'Default business hours end time', 1),
('working_days', '["monday","tuesday","wednesday","thursday","friday"]', 'json', 'sla', 'Working days for SLA calculation', 1),
('auto_escalate_enabled', 'true', 'boolean', 'escalation', 'Enable automatic escalation', 1),
('escalation_check_interval', '15', 'integer', 'escalation', 'Check for escalation every N minutes', 1),
('notify_client_on_escalation', 'true', 'boolean', 'notifications', 'Send notification to client when ticket is escalated', 1),
('max_escalation_levels', '3', 'integer', 'escalation', 'Maximum escalation levels', 1),
('sla_warning_threshold', '80', 'integer', 'sla', 'Send warning when SLA reaches N% of deadline', 1);

-- ============================================
-- DEFAULT PASSWORDS
-- ============================================
-- All default passwords are: password123
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
