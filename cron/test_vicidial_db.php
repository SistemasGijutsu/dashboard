<?php
/**
 * Test de conexión DIRECTA a la base de datos de Vicidial
 */

require_once __DIR__ . '/../config/config.php';

echo "\n==========================================\n";
echo "TEST DE CONEXIÓN A BD DE VICIDIAL\n";
echo "==========================================\n\n";

echo "Host: " . VICIDIAL_DB_HOST . "\n";
echo "Base de datos: " . VICIDIAL_DB_NAME . "\n";
echo "Usuario: " . VICIDIAL_DB_USER . "\n";
echo "Puerto: " . VICIDIAL_DB_PORT . "\n\n";

try {
    $vicidialDB = new VicidialDatabase();
    
    echo "✅ Conexión exitosa!\n\n";
    
    echo "Probando obtener datos...\n";
    $data = $vicidialDB->getDashboardData();
    
    if (empty($data)) {
        echo "⚠️ No hay datos disponibles (puede que no haya llamadas hoy)\n\n";
    } else {
        echo "✅ Datos obtenidos: " . count($data) . " agentes\n\n";
        
        echo "Primeros 5 agentes:\n";
        echo str_repeat("-", 80) . "\n";
        printf("%-10s | %-15s | %-12s | %-8s | %s\n", "Usuario", "Nombre", "Campaña", "Llamadas", "Tiempo");
        echo str_repeat("-", 80) . "\n";
        
        foreach (array_slice($data, 0, 5) as $agent) {
            printf("%-10s | %-15s | %-12s | %8d | %s\n",
                $agent['vicidial_user'],
                substr($agent['name'], 0, 15),
                substr($agent['campaign'], 0, 12),
                $agent['calls_today'],
                gmdate("H:i:s", $agent['talk_time_today'])
            );
        }
        echo str_repeat("-", 80) . "\n";
    }
    
    echo "\n✅ Test completado exitosamente!\n";
    echo "==========================================\n\n";
    
} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "\n";
    echo "SOLUCIÓN:\n";
    echo "1. Verifica que el servidor de Vicidial permita conexiones remotas a MySQL\n";
    echo "2. Verifica las credenciales en config/config.php:\n";
    echo "   - VICIDIAL_DB_HOST\n";
    echo "   - VICIDIAL_DB_USER\n";
    echo "   - VICIDIAL_DB_PASS\n";
    echo "   - VICIDIAL_DB_NAME\n";
    echo "3. Asegúrate de que el firewall permita conexiones al puerto 3306\n\n";
    echo "==========================================\n\n";
    exit(1);
}
