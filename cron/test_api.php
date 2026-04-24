<?php
/**
 * Script de prueba de API de Vicidial
 * Muestra exactamente qué responde la API
 */

require_once __DIR__ . '/../config/config.php';

echo "═══════════════════════════════════════════════════\n";
echo "  TEST API VICIDIAL\n";
echo "═══════════════════════════════════════════════════\n\n";

// URL de la API
$url = VICIDIAL_NON_AGENT_URL . '?' . http_build_query([
    'source' => VICIDIAL_SOURCE,
    'user' => VICIDIAL_USER,
    'pass' => VICIDIAL_PASS,
    'function' => 'logged_in_agents'
]);

echo "URL: " . VICIDIAL_NON_AGENT_URL . "\n";
echo "Usuario: " . VICIDIAL_USER . "\n";
echo "Función: logged_in_agents\n\n";

echo "Conectando...\n\n";

// Hacer la petición
$response = @file_get_contents($url);

if (!$response) {
    echo "❌ ERROR: No se pudo conectar a la API\n";
    echo "Verifica:\n";
    echo "- Que el servidor esté accesible\n";
    echo "- Que las credenciales sean correctas\n";
    exit(1);
}

// Verificar errores
if (stripos($response, 'ERROR') !== false) {
    echo "❌ ERROR EN LA API:\n";
    echo $response . "\n";
    exit(1);
}

echo "✅ Conexión exitosa\n\n";
echo "═══════════════════════════════════════════════════\n";
echo "  RESPUESTA COMPLETA DE LA API:\n";
echo "═══════════════════════════════════════════════════\n\n";

echo $response . "\n\n";

echo "═══════════════════════════════════════════════════\n";
echo "  ANÁLISIS DE LA RESPUESTA:\n";
echo "═══════════════════════════════════════════════════\n\n";

// Limpiar y dividir
$response = trim($response);
$agentLines = preg_split('/\s+/', $response);
$agentLines = array_filter($agentLines, function($line) {
    return !empty(trim($line));
});

echo "Total de líneas detectadas: " . count($agentLines) . "\n\n";

echo "═══════════════════════════════════════════════════\n";
echo "  AGENTES DETECTADOS:\n";
echo "═══════════════════════════════════════════════════\n\n";

$counter = 1;
foreach ($agentLines as $line) {
    $fields = explode('|', $line);
    
    echo "Agente #{$counter}:\n";
    echo "  Línea completa: " . substr($line, 0, 100) . "...\n";
    echo "  Total campos: " . count($fields) . "\n";
    
    if (count($fields) >= 8) {
        echo "  Usuario: " . (isset($fields[0]) ? $fields[0] : 'N/A') . "\n";
        echo "  Campaña: " . (isset($fields[1]) ? $fields[1] : 'N/A') . "\n";
        echo "  Estado: " . (isset($fields[3]) ? $fields[3] : 'N/A') . "\n";
        echo "  Nombre: " . (isset($fields[7]) ? $fields[7] : 'N/A') . "\n";
    } else {
        echo "  ⚠ LÍNEA INVÁLIDA (menos de 8 campos)\n";
    }
    
    echo "\n";
    $counter++;
}

echo "═══════════════════════════════════════════════════\n";
echo "  RESUMEN:\n";
echo "═══════════════════════════════════════════════════\n\n";

$valid = 0;
$invalid = 0;

foreach ($agentLines as $line) {
    $fields = explode('|', $line);
    if (count($fields) >= 8) {
        $valid++;
    } else {
        $invalid++;
    }
}

echo "✅ Agentes válidos: {$valid}\n";
echo "❌ Líneas inválidas: {$invalid}\n";
echo "\nTotal: " . count($agentLines) . "\n\n";

if ($valid == 0) {
    echo "⚠️ PROBLEMA: No se detectaron agentes válidos\n";
    echo "Verifica que haya agentes logueados en Vicidial\n";
} else {
    echo "✅ Todo parece estar bien!\n";
    echo "Si sync_vicidial_api.php no funciona, ejecuta con DEBUG_MODE = true\n";
}

echo "\n";
