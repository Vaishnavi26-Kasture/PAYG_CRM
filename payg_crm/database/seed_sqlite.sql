-- Seed Data for PayG CRM (SQLite)
-- Sample users, departments, and initial configuration

-- Insert Users (password: password123, hashed would be in production)
INSERT INTO users (email, password, name, phone, user_type, status) VALUES
('admin@payg.in', 'password123', 'System Administrator', '+91-9876543210', 'employee', 'active'),
('dept.sales@payg.in', 'password123', 'Sales Department Admin', '+91-9876543211', 'department_admin', 'active'),
('dept.service@payg.in', 'password123', 'Service Department Admin', '+91-9876543212', 'department_admin', 'active'),
('dept.tech@payg.in', 'password123', 'Technical Department Admin', '+91-9876543213', 'department_admin', 'active'),
('dept.accounts@payg.in', 'password123', 'Accounts Department Admin', '+91-9876543214', 'department_admin', 'active'),
('sarah.williams@payg.in', 'password123', 'Sarah Williams', '+91-9876543215', 'employee', 'active'),
('mike.johnson@payg.in', 'password123', 'Mike Johnson', '+91-9876543216', 'employee', 'active'),
('raj.sharma@payg.in', 'password123', 'Raj Sharma', '+91-9876543217', 'employee', 'active'),
('priya.patel@payg.in', 'password123', 'Priya Patel', '+91-9876543218', 'employee', 'active'),
('john.doe@techcorp.com', 'password123', 'John Doe', '+91-9123456780', 'client', 'active'),
('jane.smith@digitalsol.com', 'password123', 'Jane Smith', '+91-9123456781', 'client', 'active'),
('alex.brown@startup.io', 'password123', 'Alex Brown', '+91-9123456782', 'client', 'active');

-- Insert Departments
INSERT INTO departments (name, code, description, working_hours, timezone, status) VALUES
('Sales Department', 'SALES', 'Handles sales inquiries and lead management', '{"monday":{"start":"09:00","end":"18:00"},"tuesday":{"start":"09:00","end":"18:00"},"wednesday":{"start":"09:00","end":"18:00"},"thursday":{"start":"09:00","end":"18:00"},"friday":{"start":"09:00","end":"18:00"}}', 'Asia/Kolkata', 'active'),
('Customer Service', 'SERVICE', 'General customer support and service requests', '{"monday":{"start":"08:00","end":"20:00"},"tuesday":{"start":"08:00","end":"20:00"},"wednesday":{"start":"08:00","end":"20:00"},"thursday":{"start":"08:00","end":"20:00"},"friday":{"start":"08:00","end":"20:00"},"saturday":{"start":"10:00","end":"18:00"}}', 'Asia/Kolkata', 'active'),
('Technical Support', 'TECH', 'Technical issues and troubleshooting', '{"monday":{"start":"24/7"},"tuesday":{"start":"24/7"},"wednesday":{"start":"24/7"},"thursday":{"start":"24/7"},"friday":{"start":"24/7"},"saturday":{"start":"24/7"},"sunday":{"start":"24/7"}}', 'Asia/Kolkata', 'active'),
('Accounts & Billing', 'ACCOUNTS', 'Billing, payments, and account management', '{"monday":{"start":"09:30","end":"17:30"},"tuesday":{"start":"09:30","end":"17:30"},"wednesday":{"start":"09:30","end":"17:30"},"thursday":{"start":"09:30","end":"17:30"},"friday":{"start":"09:30","end":"17:30"}}', 'Asia/Kolkata', 'active');

-- Insert Employees
INSERT INTO employees (user_id, employee_code, role, designation, primary_department_id, status) VALUES
(1, 'EMP001', 'admin', 'System Administrator', NULL, 'online'),
(6, 'EMP005', 'agent', 'Sales Executive', 1, 'online'),
(7, 'EMP006', 'agent', 'Support Specialist', 2, 'online'),
(8, 'EMP007', 'agent', 'Technical Support Engineer', 3, 'online'),
(9, 'EMP008', 'agent', 'Accounts Specialist', 4, 'online');

-- Insert Clients
INSERT INTO clients (user_id, client_code, business_name, registered_mobile, merchant_type, tier, address, city, state, status) VALUES
(10, 'CLI001', 'Tech Corp Solutions', '+91-9123456780', 'gold', 'premium', '123 Tech Street', 'Mumbai', 'Maharashtra', 'active'),
(11, 'CLI002', 'Digital Solutions Ltd', '+91-9123456781', 'silver', 'basic', '456 Digital Ave', 'Bangalore', 'Karnataka', 'active'),
(12, 'CLI003', 'Startup.io', '+91-9123456782', 'bronze', 'premium', '789 Startup Plaza', 'Delhi', 'Delhi', 'active');

-- Insert Ticket Types
INSERT INTO ticket_types (name, code, description, default_department_id, keywords, status) VALUES
('Product Inquiry', 'PROD_INQ', 'Questions about products and services', 1, '["product", "price", "feature", "demo"]', 'active'),
('Technical Issue', 'TECH_ISS', 'Technical problems and bugs', 3, '["error", "bug", "not working", "crash", "technical"]', 'active'),
('Billing Query', 'BILL_QRY', 'Billing and payment related queries', 4, '["bill", "payment", "invoice", "charge", "refund"]', 'active'),
('Account Management', 'ACC_MGT', 'Account changes and updates', 4, '["account", "profile", "update", "change", "delete"]', 'active'),
('General Support', 'GEN_SUP', 'General customer support requests', 2, '["help", "support", "assistance", "query"]', 'active');

-- Insert SLA Policies (Department × Ticket Type × Priority)
INSERT INTO sla_policies (department_id, ticket_type_id, priority, response_time_minutes, resolution_time_minutes, response_time_business_hours, enable_escalation, escalation_time_minutes, status) VALUES
-- Sales Department
(1, 1, 'critical', 15, 60, 1, 1, 30, 'active'),
(1, 1, 'high', 30, 120, 1, 1, 60, 'active'),
(1, 1, 'medium', 60, 240, 1, 1, 120, 'active'),
(1, 1, 'low', 120, 480, 1, 0, NULL, 'active'),
-- Technical Support (24/7)
(3, 2, 'critical', 10, 30, 0, 1, 15, 'active'),
(3, 2, 'high', 20, 60, 0, 1, 30, 'active'),
(3, 2, 'medium', 60, 180, 0, 1, 60, 'active'),
(3, 2, 'low', 120, 480, 0, 0, NULL, 'active'),
-- Accounts & Billing
(4, 3, 'critical', 20, 90, 1, 1, 45, 'active'),
(4, 3, 'high', 40, 180, 1, 1, 90, 'active'),
(4, 3, 'medium', 120, 360, 1, 1, 180, 'active'),
(4, 3, 'low', 240, 720, 1, 0, NULL, 'active');

-- Insert Escalation Rules
INSERT INTO escalation_rules (name, department_id, ticket_type_id, trigger_type, trigger_time_minutes, escalation_level, escalate_to_role, notification_channels, status) VALUES
-- Sales Escalations
('Sales - Level 1 Escalation', 1, 1, 'sla_breach', 30, 1, 'supervisor', '["email", "whatsapp"]', 'active'),
('Sales - Level 2 Escalation', 1, 1, 'no_response', 60, 2, 'manager', '["email", "whatsapp"]', 'active'),
('Sales - Level 3 Escalation', 1, 1, 'client_complaint', NULL, 3, 'department_head', '["email", "whatsapp"]', 'active'),
-- Tech Escalations
('Tech - Level 1 Escalation', 3, 2, 'sla_breach', 15, 1, 'supervisor', '["email"]', 'active'),
('Tech - Level 2 Escalation', 3, 2, 'no_response', 30, 2, 'manager', '["email", "whatsapp"]', 'active'),
('Tech - Critical Escalation', 3, 2, 'manual', NULL, 4, 'admin', '["email", "whatsapp"]', 'active'),
-- Billing Escalations
('Billing - Level 1 Escalation', 4, 3, 'sla_breach', 45, 1, 'supervisor', '["email"]', 'active'),
('Billing - Level 2 Escalation', 4, 3, 'no_response', 90, 2, 'manager', '["email", "whatsapp"]', 'active');

-- Insert Sample KB Articles
INSERT INTO kb_articles (title, content, category, tags, author_id, views, status) VALUES
('How to Reset Your Password', 'To reset your password: 1. Click "Forgot Password" 2. Enter your email 3. Check your inbox for reset link 4. Create new password', 'Account Management', '["password", "reset", "login"]', 1, 150, 'published'),
('Understanding Your Bill', 'Your monthly bill includes: 1. Subscription charges 2. Usage charges 3. Additional services 4. Taxes and fees', 'Billing', '["bill", "invoice", "charges"]', 1, 200, 'published'),
('Troubleshooting Connection Issues', 'If you experience connection problems: 1. Check your internet 2. Clear browser cache 3. Try different browser 4. Contact support if issue persists', 'Technical', '["connection", "troubleshoot", "technical"]', 1, 180, 'published');
