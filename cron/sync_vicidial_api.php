<?php
/**
 * Script de Sincronización con Vicidial (usando NON-AGENT API)
 * 
 * Este script debe ejecutarse cada 60 segundos
 * 
 * VENTAJA: No requiere acceso directo a la BD de Vicidial
 * Usa la NON-AGENT API que ya tienes funcionando
 */

require_once __DIR__ . '/../config/config.php';

$startTime = microtime(true);

// Modelos
$agentModel = new Agent();
$callModel = new Call();
$realtimeModel = new AgentRealtime();
$syncLog = new SyncLog();

echo "========================================\n";
echo "Sincronización Vicidial - " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

try {
    // =====================================================
    // 1. OBTENER AGENTES LOGUEADOS (logged_in_agents)
    // =====================================================
    
    $url = VICIDIAL_NON_AGENT_URL . '?' . http_build_query([
        'source' => VICIDIAL_SOURCE,
        'user' => VICIDIAL_USER,
        'pass' => VICIDIAL_PASS,
        'function' => 'logged_in_agents'
    ]);
    
    echo "🔄 Consultando agentes activos...\n";
    
    $response = file_get_contents($url);
    
    if (!$response) {
        throw new Exception("No se pudo conectar a la API de Vicidial");
    }
    
    // Mostrar preview de la respuesta para debug
    if (DEBUG_MODE) {
        echo "\n--- DEBUG: Respuesta de la API ---\n";
        echo substr($response, 0, 500) . "...\n";
        echo "--- FIN DEBUG ---\n\n";
    }
    
    // Verificar si hay error
    if (strpos($response, 'ERROR') !== false) {
        throw new Exception("Error de API: " . $response);
    }
    
    // Parsear respuesta
    // Formato: user|campaign|server|status|lead_id|uniqueid|callerid|firstname|closer_campaigns|last_update_time
    // Los agentes vienen separados por espacios
    
    // Limpiar la respuesta
    $response = trim($response);
    
    // Dividir por espacios (cada agente está separado por espacio)
    $agentLines = preg_split('/\s+/', $response);
    
    // Filtrar líneas vacías
    $agentLines = array_filter($agentLines, function($line) {
        return !empty(trim($line));
    });
    
    echo "✓ Obtenidos " . count($agentLines) . " agentes de la API\n\n";
    
    $agentsProcessed = 0;
    $agentsActive = 0;
    $agentsSkipped = 0;
    
    foreach ($agentLines as $agentData) {
        $fields = explode('|', trim($agentData));
        
        // Verificar que tenga al menos los campos mínimos necesarios
        if (count($fields) < 8) {
            echo "  ⚠ Línea ignorada (campos insuficientes): " . substr($agentData, 0, 50) . "...\n";
            $agentsSkipped++;
            continue;
        }
        
        $user = trim($fields[0]);
        $campaign = isset($fields[1]) ? trim($fields[1]) : '';
        $server = isset($fields[2]) ? trim($fields[2]) : '';
        $status = isset($fields[3]) ? trim($fields[3]) : 'UNKNOWN';
        $lead_id = isset($fields[4]) ? trim($fields[4]) : '';
        $uniqueid = isset($fields[5]) ? trim($fields[5]) : '';
        $callerid = isset($fields[6]) ? trim($fields[6]) : '';
        $firstname = isset($fields[7]) ? trim($fields[7]) : '';
        $closer_campaigns = isset($fields[8]) ? trim($fields[8]) : '';
        $last_update_time = isset($fields[9]) ? trim($fields[9]) : '';
        
        // Validar que el usuario no esté vacío
        if (empty($user)) {
            echo "  ⚠ Agente sin usuario, ignorado\n";
            $agentsSkipped++;
            continue;
        }
        
        echo "  → Procesando: {$user} ({$firstname}) - {$status}\n";
        
        // Actualizar/Crear agente
        $agentModel->createOrUpdate([
            'vicidial_user' => $user,
            'name' => $firstname,
            'campaign' => $campaign,
            'phone' => $callerid,
            'status' => $status
        ]);
        
        // Actualizar estado en tiempo real
        $currentRealtime = $realtimeModel->findByAgent($user);
        
        $realtimeData = [
            'status' => $status,
            'campaign' => $campaign
        ];
        
        // Si está en llamada, registrar
        if ($status === 'INCALL' && !empty($uniqueid) && !empty($lead_id)) {
            // Verificar si ya existe esta llamada
            $existingCall = $callModel->findByUniqueid($uniqueid);
            
            if (!$existingCall) {
                // Nueva llamada
                $callModel->createCall([
                    'uniqueid' => $uniqueid,
                    'agent_user' => $user,
                    'lead_id' => $lead_id,
                    'phone_number' => $callerid ?? '',
                    'status' => 'ACTIVE',
                    'campaign' => $campaign,
                    'start_time' => date('Y-m-d H:i:s'),
                    'call_type' => 'OUTBOUND'
                ]);
                
                echo "  📞 Nueva llamada: {$user} → {$uniqueid}\n";
            }
        }
        
        // Si cambió de INCALL a otro estado, cerrar la llamada
        if ($currentRealtime && $currentRealtime['status'] === 'INCALL' && $status !== 'INCALL') {
            // Buscar la última llamada activa del agente
            $lastCall = $callModel->getLastCallByAgent($user);
            
            if ($lastCall && !$lastCall['end_time']) {
                $callDuration = time() - strtotime($lastCall['start_time']);
                
                $callModel->updateCall($lastCall['uniqueid'], [
                    'end_time' => date('Y-m-d H:i:s'),
                    'duration' => $callDuration,
                    'talk_time' => $callDuration,
                    'status' => 'COMPLETED'
                ]);
                
                // Incrementar métricas
                $realtimeModel->incrementCalls($user, $callDuration, 0);
                $realtimeModel->updateLastCallFinish($user);
                
                echo "  ✓ Llamada finalizada: {$user} → Duración: {$callDuration}s\n";
            }
        }
        
        $realtimeModel->updateOrCreate($user, $realtimeData);
        Total en API: " . count($agentLines) . "\n";
    echo "  - Agentes procesados: {$agentsProcessed}\n";
    echo "  - Agentes activos: {$agentsActive}\n";
    echo "  - Agentes ignorados: {$agentsSkipped
        
        if ($status !== 'OFFLINE') {
            $agentsActive++;
        }
    }
    
    echo "\n📊 Resumen:\n";
    echo "  - Agentes procesados: {$agentsProcessed}\n";
    echo "  - Agentes activos: {$agentsActive}\n";
    
    // =====================================================
    // 2. OBTENER ESTADÍSTICAS DE CAMPAÑA (campaign_stats)
    // =====================================================
    
    $urlStats = VICIDIAL_NON_AGENT_URL . '?' . http_build_query([
        'source' => VICIDIAL_SOURCE,
        'user' => VICIDIAL_USER,
        'pass' => VICIDIAL_PASS,
        'function' => 'campaign_stats',
        'campaign_id' => 'BASEVENT', // Cambiar según tu campaña
        'datetime_start' => date('Y-m-d') . '+00:00:00',
        'datetime_end' => date('Y-m-d') . '+23:59:59'
    ]);
    
    echo "\n🔄 Consultando estadísticas de campaña...\n";
    
    $statsResponse = @file_get_contents($urlStats);
    
    if ($statsResponse && strpos($statsResponse, 'ERROR') === false) {
        echo "✓ Estadísticas obtenidas\n";
        // Puedes procesar las estadísticas aquí si necesitas
    }
    
    // =====================================================
    // REGISTRAR LOG EXITOSO
    // =====================================================
    $executionTime = round(microtime(true) - $startTime, 3);
    
    $syncLog->log(
        'vicidial_api_sync',
        'SUCCESS',
        "Agentes: {$agentsProcessed} | Activos: {$agentsActive}",
        $executionTime
    );
    
    echo "\n✅ Sincronización completada en {$executionTime}s\n";
    echo "========================================\n";
    
} catch (Exception $e) {
    // Error
    $executionTime = round(microtime(true) - $startTime, 3);
    
    $errorMsg = $e->getMessage();
    
    $syncLog->log(
        'vicidial_api_sync',
        'ERROR',
        $errorMsg,
        $executionTime
    );
    
    echo "\n❌ ERROR: {$errorMsg}\n";
    echo "========================================\n";
    
    if (DEBUG_MODE) {
        echo "\n" . $e->getTraceAsString() . "\n";
    }
}
