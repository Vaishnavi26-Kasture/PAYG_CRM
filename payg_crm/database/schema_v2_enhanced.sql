-- ============================================
-- PayG SuperChat CRM - Enhanced Schema V2
-- Multi-User System with Departments, SLA & Escalation
-- ============================================

-- ============================================
-- USER TYPES AND AUTHENTICATION
-- ============================================

-- Unified users table for all user types
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  user_type ENUM('employee', 'client', 'department_admin') NOT NULL,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  is_active TINYINT(1) DEFAULT 1,
  email_verified TINYINT(1) DEFAULT 0,
  phone_verified TINYINT(1) DEFAULT 0,
  last_login TIMESTAMP NULL,
  failed_login_attempts INT DEFAULT 0,
  locked_until TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_email (email),
  INDEX idx_users_user_type (user_type),
  INDEX idx_users_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DEPARTMENTS (Replacing old Teams concept)
-- ============================================

-- Departments table - organizational units
CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  code VARCHAR(20) UNIQUE NOT NULL,
  description TEXT,
  email VARCHAR(255),
  phone VARCHAR(20),
  department_head_id INT,
  parent_department_id INT,
  is_active TINYINT(1) DEFAULT 1,
  working_hours JSON, -- {"monday": {"start": "09:00", "end": "17:00"}, ...}
  timezone VARCHAR(50) DEFAULT 'Asia/Kolkata',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (department_head_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (parent_department_id) REFERENCES departments(id) ON DELETE SET NULL,
  INDEX idx_departments_name (name),
  INDEX idx_departments_code (code),
  INDEX idx_departments_is_active (is_active),
  INDEX idx_departments_parent (parent_department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- EMPLOYEES (Staff/Agents)
-- ============================================

-- Employees table
CREATE TABLE IF NOT EXISTS employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNIQUE NOT NULL,
  employee_code VARCHAR(50) UNIQUE NOT NULL,
  designation VARCHAR(100),
  role ENUM('admin', 'supervisor', 'agent', 'manager') NOT NULL,
  primary_department_id INT,
  status ENUM('online', 'offline', 'busy', 'away', 'on_leave') DEFAULT 'offline',
  hire_date DATE,
  skills JSON, -- ["technical_support", "sales", "customer_service"]
  max_concurrent_tickets INT DEFAULT 10,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (primary_department_id) REFERENCES departments(id) ON DELETE SET NULL,
  INDEX idx_employees_user_id (user_id),
  INDEX idx_employees_code (employee_code),
  INDEX idx_employees_department (primary_department_id),
  INDEX idx_employees_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Department employee assignments (many-to-many)
CREATE TABLE IF NOT EXISTS department_employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_id INT NOT NULL,
  employee_id INT NOT NULL,
  role_in_department ENUM('member', 'supervisor', 'manager') DEFAULT 'member',
  can_view_all_tickets TINYINT(1) DEFAULT 0,
  assigned_date DATE NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
  UNIQUE KEY unique_dept_employee (department_id, employee_id),
  INDEX idx_dept_emp_department (department_id),
  INDEX idx_dept_emp_employee (employee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CLIENTS (Customers)
-- ============================================

-- Clients table
CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNIQUE NOT NULL,
  client_code VARCHAR(50) UNIQUE NOT NULL,
  business_name VARCHAR(255),
  website VARCHAR(255),
  industry VARCHAR(100),
  company_size ENUM('individual', 'small', 'medium', 'large', 'enterprise'),
  address TEXT,
  city VARCHAR(100),
  state VARCHAR(100),
  country VARCHAR(100) DEFAULT 'India',
  pincode VARCHAR(20),
  billing_email VARCHAR(255),
  tax_id VARCHAR(50),
  client_type ENUM('individual', 'business', 'corporate') DEFAULT 'individual',
  tier ENUM('free', 'basic', 'premium', 'enterprise') DEFAULT 'free',
  status ENUM('active', 'inactive', 'suspended', 'blocked') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_clients_user_id (user_id),
  INDEX idx_clients_code (client_code),
  INDEX idx_clients_status (status),
  INDEX idx_clients_tier (tier)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TICKET TYPES
-- ============================================

-- Ticket types/categories
CREATE TABLE IF NOT EXISTS ticket_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  code VARCHAR(20) NOT NULL UNIQUE,
  description TEXT,
  department_id INT,
  default_priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
  requires_approval TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  INDEX idx_ticket_types_code (code),
  INDEX idx_ticket_types_department (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ENHANCED TICKETS
-- ============================================

-- Tickets table with department support
CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_number VARCHAR(50) UNIQUE NOT NULL,
  client_id INT NOT NULL,
  ticket_type_id INT NOT NULL,
  channel ENUM('chat', 'email', 'phone', 'whatsapp_chat', 'whatsapp_call', 'web_form', 'api') NOT NULL,
  subject VARCHAR(500) NOT NULL,
  description TEXT,
  priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
  status ENUM('open', 'assigned', 'in_progress', 'pending_client', 'pending_internal', 'resolved', 'closed', 'cancelled') DEFAULT 'open',
  
  -- Assignment fields
  assigned_department_id INT,
  assigned_employee_id INT,
  created_by_employee_id INT,
  
  -- SLA fields
  sla_policy_id INT,
  sla_response_due TIMESTAMP NULL,
  sla_resolution_due TIMESTAMP NULL,
  sla_response_met TINYINT(1),
  sla_resolution_met TINYINT(1),
  first_response_at TIMESTAMP NULL,
  resolved_at TIMESTAMP NULL,
  closed_at TIMESTAMP NULL,
  
  -- Escalation fields
  escalation_level INT DEFAULT 0,
  escalated_to_employee_id INT,
  escalated_at TIMESTAMP NULL,
  escalation_reason TEXT,
  
  -- Metadata
  tags JSON, -- ["urgent", "vip_client", "payment_issue"]
  custom_fields JSON,
  rating INT CHECK (rating BETWEEN 1 AND 5),
  feedback TEXT,
  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
  FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE RESTRICT,
  FOREIGN KEY (assigned_department_id) REFERENCES departments(id) ON DELETE SET NULL,
  FOREIGN KEY (assigned_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (escalated_to_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  
  INDEX idx_tickets_number (ticket_number),
  INDEX idx_tickets_client (client_id),
  INDEX idx_tickets_type (ticket_type_id),
  INDEX idx_tickets_department (assigned_department_id),
  INDEX idx_tickets_employee (assigned_employee_id),
  INDEX idx_tickets_status (status),
  INDEX idx_tickets_priority (priority),
  INDEX idx_tickets_sla_response (sla_response_due),
  INDEX idx_tickets_sla_resolution (sla_resolution_due),
  INDEX idx_tickets_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SLA POLICIES (Department + Ticket Type)
-- ============================================

-- SLA policies table
CREATE TABLE IF NOT EXISTS sla_policies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  department_id INT NOT NULL,
  ticket_type_id INT NOT NULL,
  priority ENUM('low', 'medium', 'high', 'critical') NOT NULL,
  
  -- Response time in minutes
  response_time_minutes INT NOT NULL,
  response_time_business_hours TINYINT(1) DEFAULT 1,
  
  -- Resolution time in minutes
  resolution_time_minutes INT NOT NULL,
  resolution_time_business_hours TINYINT(1) DEFAULT 1,
  
  -- Escalation settings
  enable_escalation TINYINT(1) DEFAULT 1,
  escalation_time_minutes INT, -- Time before escalation
  
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE CASCADE,
  
  UNIQUE KEY unique_sla_policy (department_id, ticket_type_id, priority),
  INDEX idx_sla_department (department_id),
  INDEX idx_sla_ticket_type (ticket_type_id),
  INDEX idx_sla_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ESCALATION MATRIX
-- ============================================

-- Escalation rules
CREATE TABLE IF NOT EXISTS escalation_rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  department_id INT NOT NULL,
  ticket_type_id INT,
  priority ENUM('low', 'medium', 'high', 'critical'),
  
  -- Trigger conditions
  trigger_type ENUM('sla_breach', 'no_response', 'client_complaint', 'manual') NOT NULL,
  trigger_time_minutes INT, -- Time after which to escalate
  
  -- Escalation levels (hierarchical)
  escalation_level INT NOT NULL,
  escalate_to_role ENUM('supervisor', 'manager', 'department_head', 'admin'),
  escalate_to_employee_id INT,
  escalate_to_department_id INT,
  
  -- Notifications
  notify_employee TINYINT(1) DEFAULT 1,
  notify_client TINYINT(1) DEFAULT 0,
  notification_template TEXT,
  
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  FOREIGN KEY (ticket_type_id) REFERENCES ticket_types(id) ON DELETE SET NULL,
  FOREIGN KEY (escalate_to_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (escalate_to_department_id) REFERENCES departments(id) ON DELETE SET NULL,
  
  INDEX idx_escalation_department (department_id),
  INDEX idx_escalation_ticket_type (ticket_type_id),
  INDEX idx_escalation_level (escalation_level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Escalation history
CREATE TABLE IF NOT EXISTS ticket_escalations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  escalation_rule_id INT,
  escalation_level INT NOT NULL,
  escalated_from_employee_id INT,
  escalated_to_employee_id INT,
  escalated_to_department_id INT,
  reason TEXT NOT NULL,
  status ENUM('pending', 'acknowledged', 'resolved', 'cancelled') DEFAULT 'pending',
  acknowledged_at TIMESTAMP NULL,
  resolved_at TIMESTAMP NULL,
  escalated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
  FOREIGN KEY (escalation_rule_id) REFERENCES escalation_rules(id) ON DELETE SET NULL,
  FOREIGN KEY (escalated_from_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (escalated_to_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (escalated_to_department_id) REFERENCES departments(id) ON DELETE SET NULL,
  
  INDEX idx_ticket_escalations_ticket (ticket_id),
  INDEX idx_ticket_escalations_level (escalation_level),
  INDEX idx_ticket_escalations_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TICKET INTERACTIONS
-- ============================================

-- Ticket interactions (comments, updates, status changes)
CREATE TABLE IF NOT EXISTS ticket_interactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  user_id INT NOT NULL,
  user_type ENUM('employee', 'client', 'system') NOT NULL,
  interaction_type ENUM('comment', 'status_change', 'assignment', 'escalation', 'resolution', 'note') NOT NULL,
  message TEXT,
  is_internal TINYINT(1) DEFAULT 0,
  attachments JSON,
  time_spent_minutes INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  
  INDEX idx_interactions_ticket (ticket_id),
  INDEX idx_interactions_user (user_id),
  INDEX idx_interactions_type (interaction_type),
  INDEX idx_interactions_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- NOTIFICATIONS
-- ============================================

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  ticket_id INT,
  notification_type ENUM('ticket_assigned', 'ticket_escalated', 'sla_warning', 'sla_breach', 'ticket_resolved', 'new_comment', 'status_change') NOT NULL,
  title VARCHAR(255) NOT NULL,
  message TEXT,
  priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
  is_read TINYINT(1) DEFAULT 0,
  read_at TIMESTAMP NULL,
  link VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
  
  INDEX idx_notifications_user (user_id),
  INDEX idx_notifications_ticket (ticket_id),
  INDEX idx_notifications_read (is_read),
  INDEX idx_notifications_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SYSTEM SETTINGS
-- ============================================

-- System settings for SLA and escalation configuration
CREATE TABLE IF NOT EXISTS system_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) UNIQUE NOT NULL,
  setting_value TEXT,
  setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
  category VARCHAR(50),
  description TEXT,
  is_editable TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  INDEX idx_settings_key (setting_key),
  INDEX idx_settings_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- AUDIT LOG
-- ============================================

-- Comprehensive audit log
CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  user_type ENUM('employee', 'client', 'system'),
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(50) NOT NULL,
  entity_id INT,
  old_value JSON,
  new_value JSON,
  ip_address VARCHAR(45),
  user_agent TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  
  INDEX idx_audit_user (user_id),
  INDEX idx_audit_entity (entity_type, entity_id),
  INDEX idx_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- VIEWS FOR EASY QUERYING
-- ============================================

-- View: Ticket details with all related information
CREATE OR REPLACE VIEW v_ticket_details AS
SELECT 
  t.id,
  t.ticket_number,
  t.subject,
  t.description,
  t.priority,
  t.status,
  t.channel,
  
  -- Client info
  c.client_code,
  u_client.name AS client_name,
  u_client.email AS client_email,
  u_client.phone AS client_phone,
  
  -- Ticket type
  tt.name AS ticket_type_name,
  tt.code AS ticket_type_code,
  
  -- Department
  d.name AS department_name,
  d.code AS department_code,
  
  -- Assigned employee
  e.employee_code AS assigned_employee_code,
  u_emp.name AS assigned_employee_name,
  u_emp.email AS assigned_employee_email,
  
  -- SLA info
  t.sla_response_due,
  t.sla_resolution_due,
  t.sla_response_met,
  t.sla_resolution_met,
  
  -- Escalation info
  t.escalation_level,
  
  -- Timestamps
  t.created_at,
  t.first_response_at,
  t.resolved_at,
  t.closed_at
  
FROM tickets t
JOIN clients c ON t.client_id = c.id
JOIN users u_client ON c.user_id = u_client.id
JOIN ticket_types tt ON t.ticket_type_id = tt.id
LEFT JOIN departments d ON t.assigned_department_id = d.id
LEFT JOIN employees e ON t.assigned_employee_id = e.id
LEFT JOIN users u_emp ON e.user_id = u_emp.id;

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================

-- Additional composite indexes for common queries
CREATE INDEX idx_tickets_dept_status ON tickets(assigned_department_id, status);
CREATE INDEX idx_tickets_employee_status ON tickets(assigned_employee_id, status);
CREATE INDEX idx_tickets_client_status ON tickets(client_id, status);
CREATE INDEX idx_tickets_sla_check ON tickets(status, sla_resolution_due);
