USE vici_dashboard;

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

SELECT 'Tabla zoom_users creada exitosamente' AS resultado;
