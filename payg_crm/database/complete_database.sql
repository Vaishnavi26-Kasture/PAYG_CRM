-- ============================================
-- PayG CRM - Complete Database Setup Script
-- Multi-User System with Departments, SLA & Escalation
-- Version: 2.0 Enhanced
-- ============================================
--
-- This script includes:
-- 1. Full table structure (33 tables)
-- 2. Sample data for all user types
-- 3. Department configurations
-- 4. SLA policies
-- 5. Escalation rules
--
-- Usage: mysql -u root -p payg_crm < complete_database.sql
--
-- ============================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS payg_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE payg_crm;

-- Drop existing tables (careful in production!)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ticket_escalations;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS ticket_types;
DROP TABLE IF EXISTS escalation_rules;
DROP TABLE IF EXISTS sla_policies;
DROP TABLE IF EXISTS department_employees;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS system_settings;
SET FOREIGN_KEY_CHECKS = 1;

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

-- ============================================
-- SAMPLE DATA
-- ============================================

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

-- ============================================
-- COMPLETE DATABASE SETUP FINISHED
-- ============================================
