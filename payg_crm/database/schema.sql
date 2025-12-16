-- ============================================
-- PayG SuperChat CRM - MySQL Database Schema
-- Complete schema with all 27 screens support
-- ============================================

-- ============================================
-- TEAMS AND AGENTS
-- ============================================

-- Teams table (Sales, Service, Technical, Accounts/Reconciliation)
CREATE TABLE IF NOT EXISTS teams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  email VARCHAR(255),
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_teams_name (name),
  INDEX idx_teams_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Agents/Users table
CREATE TABLE IF NOT EXISTS agents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'supervisor', 'agent') NOT NULL,
  team_id INT,
  status ENUM('online', 'offline', 'busy', 'away') DEFAULT 'offline',
  is_active TINYINT(1) DEFAULT 1,
  last_login TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
  INDEX idx_agents_email (email),
  INDEX idx_agents_team_id (team_id),
  INDEX idx_agents_status (status),
  INDEX idx_agents_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CUSTOMERS
-- ============================================

-- Customers table with all required fields
CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  business_name VARCHAR(255),
  website VARCHAR(255),
  email_verified TINYINT(1) DEFAULT 0,
  mobile_verified TINYINT(1) DEFAULT 0,
  customer_type ENUM('individual', 'business') DEFAULT 'individual',
  status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_customers_email (email),
  INDEX idx_customers_mobile (mobile),
  INDEX idx_customers_status (status),
  INDEX idx_customers_customer_type (customer_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- OTP verification table
CREATE TABLE IF NOT EXISTS otp_verifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT,
  email VARCHAR(255),
  mobile VARCHAR(20),
  otp_code VARCHAR(10) NOT NULL,
  otp_type ENUM('email', 'mobile') NOT NULL,
  verified TINYINT(1) DEFAULT 0,
  expires_at TIMESTAMP NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  INDEX idx_otp_customer_id (customer_id),
  INDEX idx_otp_email (email),
  INDEX idx_otp_mobile (mobile),
  INDEX idx_otp_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TICKETS AND INTERACTIONS
-- ============================================

-- Tickets table for tracking all customer inquiries
CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_number VARCHAR(50) UNIQUE NOT NULL,
  customer_id INT NOT NULL,
  channel ENUM('chat', 'call', 'email', 'whatsapp_chat', 'whatsapp_call') NOT NULL,
  inquiry_type ENUM('sales', 'service', 'technical', 'callback', 'transaction') NOT NULL,
  subject VARCHAR(500),
  description TEXT,
  priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
  status ENUM('open', 'assigned', 'in_progress', 'pending', 'resolved', 'closed', 'cancelled') DEFAULT 'open',
  assigned_to INT,
  team_id INT,
  sla_due_at TIMESTAMP NULL,
  first_response_at TIMESTAMP NULL,
  resolved_at TIMESTAMP NULL,
  closed_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (assigned_to) REFERENCES agents(id) ON DELETE SET NULL,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
  INDEX idx_tickets_ticket_number (ticket_number),
  INDEX idx_tickets_customer_id (customer_id),
  INDEX idx_tickets_status (status),
  INDEX idx_tickets_assigned_to (assigned_to),
  INDEX idx_tickets_team_id (team_id),
  INDEX idx_tickets_created_at (created_at),
  INDEX idx_tickets_channel (channel),
  INDEX idx_tickets_inquiry_type (inquiry_type),
  INDEX idx_tickets_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Interactions table for all communications
CREATE TABLE IF NOT EXISTS interactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  customer_id INT NOT NULL,
  agent_id INT,
  channel ENUM('chat', 'call', 'email', 'whatsapp_chat', 'whatsapp_call', 'internal_note') NOT NULL,
  direction ENUM('inbound', 'outbound') NOT NULL,
  content TEXT,
  metadata JSON,
  duration INT,
  attachments JSON,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_interactions_ticket_id (ticket_id),
  INDEX idx_interactions_customer_id (customer_id),
  INDEX idx_interactions_agent_id (agent_id),
  INDEX idx_interactions_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CALL MANAGEMENT
-- ============================================

-- Calls table for detailed call tracking
CREATE TABLE IF NOT EXISTS calls (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT,
  customer_id INT NOT NULL,
  agent_id INT,
  call_number VARCHAR(20) NOT NULL,
  direction ENUM('inbound', 'outbound') NOT NULL,
  call_type ENUM('voice', 'whatsapp_voice'),
  status ENUM('ringing', 'connected', 'on_hold', 'transferred', 'ended', 'missed', 'failed') NOT NULL,
  duration INT DEFAULT 0,
  recording_url VARCHAR(500),
  notes TEXT,
  started_at TIMESTAMP NULL,
  ended_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_calls_customer_id (customer_id),
  INDEX idx_calls_agent_id (agent_id),
  INDEX idx_calls_created_at (created_at),
  INDEX idx_calls_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Call transfers tracking
CREATE TABLE IF NOT EXISTS call_transfers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  call_id INT NOT NULL,
  from_agent_id INT NOT NULL,
  to_agent_id INT,
  to_team_id INT,
  reason TEXT,
  transferred_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (call_id) REFERENCES calls(id) ON DELETE CASCADE,
  FOREIGN KEY (from_agent_id) REFERENCES agents(id) ON DELETE CASCADE,
  FOREIGN KEY (to_agent_id) REFERENCES agents(id) ON DELETE SET NULL,
  FOREIGN KEY (to_team_id) REFERENCES teams(id) ON DELETE SET NULL,
  INDEX idx_call_transfers_call_id (call_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- EMAIL MANAGEMENT
-- ============================================

-- Emails table for tracking email communications
CREATE TABLE IF NOT EXISTS emails (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT,
  customer_id INT NOT NULL,
  agent_id INT,
  from_email VARCHAR(255) NOT NULL,
  to_email VARCHAR(255) NOT NULL,
  cc_emails JSON,
  subject VARCHAR(500) NOT NULL,
  body TEXT NOT NULL,
  html_body LONGTEXT,
  attachments JSON,
  direction ENUM('inbound', 'outbound') NOT NULL,
  status ENUM('draft', 'sent', 'delivered', 'failed', 'bounced') DEFAULT 'sent',
  sent_at TIMESTAMP NULL,
  received_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_emails_ticket_id (ticket_id),
  INDEX idx_emails_customer_id (customer_id),
  INDEX idx_emails_created_at (created_at),
  INDEX idx_emails_from_email (from_email),
  INDEX idx_emails_to_email (to_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- WHATSAPP MANAGEMENT
-- ============================================

-- WhatsApp messages table
CREATE TABLE IF NOT EXISTS whatsapp_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT,
  customer_id INT NOT NULL,
  agent_id INT,
  message_id VARCHAR(255) UNIQUE,
  direction ENUM('inbound', 'outbound') NOT NULL,
  message_type ENUM('text', 'image', 'video', 'audio', 'document', 'location') NOT NULL,
  content TEXT NOT NULL,
  media_url VARCHAR(500),
  status ENUM('sent', 'delivered', 'read', 'failed') DEFAULT 'sent',
  sent_at TIMESTAMP NULL,
  delivered_at TIMESTAMP NULL,
  read_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_whatsapp_ticket_id (ticket_id),
  INDEX idx_whatsapp_customer_id (customer_id),
  INDEX idx_whatsapp_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- KNOWLEDGE BASE AND FAQs
-- ============================================

-- Knowledge base categories
CREATE TABLE IF NOT EXISTS kb_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  parent_id INT,
  sort_order INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES kb_categories(id) ON DELETE SET NULL,
  INDEX idx_kb_categories_parent_id (parent_id),
  INDEX idx_kb_categories_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Knowledge base articles
CREATE TABLE IF NOT EXISTS kb_articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  title VARCHAR(500) NOT NULL,
  content LONGTEXT NOT NULL,
  keywords VARCHAR(1000),
  view_count INT DEFAULT 0,
  helpful_count INT DEFAULT 0,
  not_helpful_count INT DEFAULT 0,
  is_published TINYINT(1) DEFAULT 0,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES kb_categories(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_kb_articles_category_id (category_id),
  INDEX idx_kb_articles_is_published (is_published),
  FULLTEXT idx_kb_articles_search (title, content, keywords)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TEMPLATES
-- ============================================

-- Response templates for quick replies
CREATE TABLE IF NOT EXISTS response_templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category ENUM('chat', 'email', 'whatsapp'),
  subject VARCHAR(500),
  content TEXT NOT NULL,
  variables JSON,
  team_id INT,
  is_active TINYINT(1) DEFAULT 1,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES agents(id) ON DELETE SET NULL,
  INDEX idx_templates_category (category),
  INDEX idx_templates_team_id (team_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SLA AND ROUTING CONFIGURATION
-- ============================================

-- SLA policies
CREATE TABLE IF NOT EXISTS sla_policies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  inquiry_type VARCHAR(50) NOT NULL,
  priority VARCHAR(50) NOT NULL,
  first_response_time INT NOT NULL,
  resolution_time INT NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_sla_inquiry_type (inquiry_type),
  INDEX idx_sla_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Routing rules for intelligent routing
CREATE TABLE IF NOT EXISTS routing_rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  channel VARCHAR(50) NOT NULL,
  keywords JSON NOT NULL,
  inquiry_type VARCHAR(50) NOT NULL,
  team_id INT NOT NULL,
  priority INT DEFAULT 0,
  confidence_threshold DECIMAL(3,2) DEFAULT 0.70,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
  INDEX idx_routing_channel (channel),
  INDEX idx_routing_inquiry_type (inquiry_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SYSTEM CONFIGURATION
-- ============================================

-- System settings
CREATE TABLE IF NOT EXISTS system_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) UNIQUE NOT NULL,
  setting_value TEXT NOT NULL,
  description TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_settings_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Business hours configuration
CREATE TABLE IF NOT EXISTS business_hours (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day_of_week TINYINT NOT NULL CHECK(day_of_week >= 0 AND day_of_week <= 6),
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_business_hours_day (day_of_week)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ANALYTICS AND REPORTS
-- ============================================

-- System uptime tracking
CREATE TABLE IF NOT EXISTS system_uptime (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(100) NOT NULL,
  status ENUM('up', 'down', 'degraded') NOT NULL,
  response_time INT,
  checked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_uptime_service (service_name),
  INDEX idx_uptime_checked_at (checked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Agent activity log
CREATE TABLE IF NOT EXISTS agent_activity (
  id INT AUTO_INCREMENT PRIMARY KEY,
  agent_id INT NOT NULL,
  activity_type ENUM('login', 'logout', 'status_change', 'ticket_assigned', 'ticket_resolved') NOT NULL,
  details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
  INDEX idx_activity_agent_id (agent_id),
  INDEX idx_activity_type (activity_type),
  INDEX idx_activity_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
