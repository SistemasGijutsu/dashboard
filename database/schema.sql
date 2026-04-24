-- ==========================================
-- BASE DE DATOS: vici_dashboard
-- Sistema de Dashboard para Call Center
-- ==========================================

CREATE DATABASE IF NOT EXISTS vici_dashboard DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vici_dashboard;

-- ==========================================
-- TABLA: agents
-- Información de agentes
-- ==========================================
CREATE TABLE IF NOT EXISTS agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vicidial_user VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100),
    campaign VARCHAR(100),
    phone VARCHAR(50),
    status VARCHAR(20) DEFAULT 'OFFLINE',
    last_state_change DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_vicidial_user (vicidial_user),
    INDEX idx_status (status),
    INDEX idx_updated_at (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: calls
-- Histórico de llamadas
-- ==========================================
CREATE TABLE IF NOT EXISTS calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uniqueid VARCHAR(50) UNIQUE,
    agent_user VARCHAR(50),
    lead_id INT,
    phone_number VARCHAR(20),
    status VARCHAR(20),
    campaign VARCHAR(100),
    start_time DATETIME,
    end_time DATETIME,
    duration INT DEFAULT 0,
    talk_time INT DEFAULT 0,
    wait_time INT DEFAULT 0,
    call_type VARCHAR(20), -- INBOUND, OUTBOUND, MANUAL
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_agent_user (agent_user),
    INDEX idx_start_time (start_time),
    INDEX idx_campaign (campaign),
    INDEX idx_uniqueid (uniqueid),
    FOREIGN KEY (agent_user) REFERENCES agents(vicidial_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: agent_realtime
-- Estado actual de agentes en tiempo real
-- ==========================================
CREATE TABLE IF NOT EXISTS agent_realtime (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_user VARCHAR(50) UNIQUE,
    status VARCHAR(20),
    campaign VARCHAR(100),
    calls_today INT DEFAULT 0,
    talk_time_today INT DEFAULT 0,
    pause_time_today INT DEFAULT 0,
    wait_time_today INT DEFAULT 0,
    last_call_time DATETIME,
    last_call_finish DATETIME,
    idle_time INT DEFAULT 0,
    last_update DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_agent_user (agent_user),
    INDEX idx_status (status),
    INDEX idx_last_update (last_update),
    FOREIGN KEY (agent_user) REFERENCES agents(vicidial_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: agent_metrics
-- Métricas agregadas por agente (día/hora)
-- ==========================================
CREATE TABLE IF NOT EXISTS agent_metrics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_user VARCHAR(50),
    date DATE,
    hour INT,
    total_calls INT DEFAULT 0,
    total_talk_time INT DEFAULT 0,
    total_wait_time INT DEFAULT 0,
    total_pause_time INT DEFAULT 0,
    avg_talk_time DECIMAL(10,2) DEFAULT 0,
    avg_wait_time DECIMAL(10,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_agent_date (agent_user, date),
    INDEX idx_date (date),
    UNIQUE KEY unique_agent_date_hour (agent_user, date, hour),
    FOREIGN KEY (agent_user) REFERENCES agents(vicidial_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: zoom_calls
-- Llamadas de Zoom
-- ==========================================
CREATE TABLE IF NOT EXISTS zoom_calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_user VARCHAR(50),
    meeting_id VARCHAR(100),
    meeting_uuid VARCHAR(255),
    topic VARCHAR(255),
    start_time DATETIME,
    end_time DATETIME,
    duration INT DEFAULT 0,
    participants INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_agent_user (agent_user),
    INDEX idx_start_time (start_time),
    INDEX idx_meeting_id (meeting_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: zoom_users
-- Usuarios de Zoom
-- ==========================================
CREATE TABLE IF NOT EXISTS zoom_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zoom_user_id VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255),
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    status VARCHAR(50) DEFAULT 'active',
    type INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_zoom_user_id (zoom_user_id),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: sync_logs
-- Logs de sincronización
-- ==========================================
CREATE TABLE IF NOT EXISTS sync_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source VARCHAR(50),
    status VARCHAR(20),
    message TEXT,
    execution_time DECIMAL(10,3),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_source (source),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- TABLA: users (administradores)
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- USUARIO POR DEFECTO (admin / admin123)
-- ==========================================
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ==========================================
-- VISTA: dashboard_summary
-- Resumen para dashboard
-- ==========================================
CREATE OR REPLACE VIEW dashboard_summary AS
SELECT 
    a.vicidial_user,
    a.name,
    a.campaign,
    a.status,
    ar.calls_today,
    ar.talk_time_today,
    ar.pause_time_today,
    ar.wait_time_today,
    ar.last_call_finish,
    CASE 
        WHEN ar.last_call_finish IS NULL THEN 0
        ELSE TIMESTAMPDIFF(SECOND, ar.last_call_finish, NOW())
    END as seconds_since_last_call,
    CASE 
        WHEN ar.calls_today > 0 THEN ROUND(ar.talk_time_today / ar.calls_today, 2)
        ELSE 0 
    END as avg_talk_time,
    ar.last_update
FROM agents a
LEFT JOIN agent_realtime ar ON a.vicidial_user = ar.agent_user
WHERE a.status != 'OFFLINE'
ORDER BY ar.calls_today DESC;
