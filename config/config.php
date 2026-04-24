<?php
// ==========================================
// CONFIGURACIÓN PRINCIPAL DEL SISTEMA
// ==========================================

// --- BASE DE DATOS ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'vici_dashboard');
define('DB_USER', 'root');  // CAMBIAR SI ES NECESARIO
define('DB_PASS', '');      // CAMBIAR SI ES NECESARIO
define('DB_CHARSET', 'utf8mb4');

// --- VICIDIAL API ---
define('VICIDIAL_URL', 'http://205.209.114.182/agc/api.php');
define('VICIDIAL_NON_AGENT_URL', 'http://205.209.114.182/vicidial/non_agent_api.php');
define('VICIDIAL_USER', 'api_dashboard');
define('VICIDIAL_PASS', 'G1ju7su2025d3s1ng5');
define('VICIDIAL_SOURCE', 'dashboard');

// --- BASE DE DATOS DE VICIDIAL (para estadísticas directas) ---
define('VICIDIAL_DB_HOST', '205.209.114.182');
define('VICIDIAL_DB_NAME', 'asterisk');  // Nombre típico de la BD de Vicidial
define('VICIDIAL_DB_USER', 'cron');      // Usuario para reportes
define('VICIDIAL_DB_PASS', '1234');      // Contraseña
define('VICIDIAL_DB_PORT', '3306');

// --- ZOOM API ---
define('ZOOM_ACCOUNT_ID', 'gr1QmeXDQna8vPG7WSXvlQ');
define('ZOOM_CLIENT_ID', 'wikXw_4tTu65vZ2g0letnQ');
define('ZOOM_CLIENT_SECRET', 'oudAFezMcWjlEGG0bSjngLrP2kNPwJ62');
define('ZOOM_API_URL', 'https://api.zoom.us/v2');
define('ZOOM_OAUTH_URL', 'https://zoom.us/oauth/token');

// --- CONFIGURACIÓN GENERAL ---
define('BASE_URL', 'http://localhost:8080/dashboard/');
define('APP_NAME', 'Vici Dashboard');
define('TIMEZONE', 'America/Mexico_City');

// --- SINCRONIZACIÓN ---
define('SYNC_INTERVAL', 60); // segundos entre sincronizaciones
define('REALTIME_REFRESH', 10); // segundos de refresh en pantalla TV

// --- DEBUG ---
define('DEBUG_MODE', true);
define('LOG_ERRORS', true);

// --- ZONA HORARIA ---
date_default_timezone_set(TIMEZONE);

// --- MANEJO DE ERRORES ---
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// --- AUTOLOAD ---
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/models/' . $class . '.php',
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../core/' . $class . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
