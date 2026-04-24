<?php
/**
 * Punto de entrada principal
 * Sistema de Dashboard para Call Center
 */

// Cargar configuración
require_once __DIR__ . '/../config/config.php';

// Obtener la URI solicitada
$requestUri = $_SERVER['REQUEST_URI'];

// Remover el prefijo /dashboard si existe
$requestUri = preg_replace('#^/dashboard/?#', '', $requestUri);
$requestUri = trim($requestUri, '/');

// Remover query string
if (($pos = strpos($requestUri, '?')) !== false) {
    $requestUri = substr($requestUri, 0, $pos);
}

// Parsear la ruta
$segments = $requestUri ? explode('/', $requestUri) : [];

// Por defecto usar DashboardController
$controllerName = 'DashboardController';
$action = 'index';
$params = [];

// Si hay segmentos, procesarlos
if (!empty($segments)) {
    // Primer segmento puede ser un controlador o una acción de Dashboard
    $firstSegment = $segments[0];
    
    // Manejar rutas especiales de sincronización
    if ($firstSegment === 'sync' && !empty($segments[1])) {
        $controllerName = 'DashboardController';
        if ($segments[1] === 'vicidial') {
            $action = 'syncVicidial';
        } elseif ($segments[1] === 'zoom') {
            $action = 'syncZoom';
        } else {
            $action = 'index';
        }
        $params = array_slice($segments, 2);
    }
    // Verificar si es un controlador válido
    else {
        $testController = ucfirst($firstSegment) . 'Controller';
        $testControllerPath = __DIR__ . '/../app/controllers/' . $testController . '.php';
        
        if (file_exists($testControllerPath)) {
            // Es un controlador
            $controllerName = $testController;
            $action = !empty($segments[1]) ? $segments[1] : 'index';
            $params = array_slice($segments, 2);
        } else {
            // Es una acción del DashboardController
            $controllerName = 'DashboardController';
            $action = $firstSegment;
            $params = array_slice($segments, 1);
        }
    }
}

// Instanciar y ejecutar
try {
    $controller = new $controllerName();
    
    if (!method_exists($controller, $action)) {
        throw new Exception("Acción no encontrada: {$action}");
    }
    
    call_user_func_array([$controller, $action], $params);
    
} catch (Exception $e) {
    // Manejo de errores
    http_response_code(500);
    
    if (DEBUG_MODE) {
        echo "<h1>Error</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        echo "<h1>Error del sistema</h1>";
        echo "<p>Ha ocurrido un error. Por favor contacte al administrador.</p>";
    }
}
