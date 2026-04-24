-- ==========================================
-- ARCHIVO OBSOLETO
-- Ya no se usa - los datos se obtienen automáticamente
-- desde Vicidial mediante sync_vicidial_api.php
-- ==========================================

-- Este archivo ya no es necesario porque:
-- 1. INSTALAR.bat ejecuta automáticamente la sincronización
-- 2. Los agentes se crean en tiempo real desde Vicidial
-- 3. No necesitas insertar datos manualmente

-- Si necesitas probar sin conexión a Vicidial,
-- puedes descomentar las siguientes líneas:

/*
USE vici_dashboard;

INSERT INTO agents (vicidial_user, name, campaign, status) VALUES
('101', 'Mercedes', 'BASEVENT', 'PAUSED'),
('102', 'Victoria', 'BASEVENT', 'INCALL'),
('103', 'Sandra', 'BASEVENT', 'PAUSED')
ON DUPLICATE KEY UPDATE 
    name = VALUES(name);

INSERT INTO agent_realtime (agent_user, status, campaign, calls_today) VALUES
('101', 'PAUSED', 'BASEVENT', 5),
('102', 'INCALL', 'BASEVENT', 12),
('103', 'PAUSED', 'BASEVENT', 8)
ON DUPLICATE KEY UPDATE
    status = VALUES(status);
*/

SELECT '⚠️ Este archivo ya no se usa - los datos vienen de Vicidial' as mensaje;
