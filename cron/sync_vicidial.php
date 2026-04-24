<?php
/**
 * Script de Sincronización con Vicidial
 * 
 * Este script debe ejecutarse cada 60 segundos (por CRON o Task Scheduler)
 * 
 * IMPORTANTE: 
 * - La API de Vicidial es limitada para obtener el estado de TODOS los agentes
 * - La forma REAL es conectarse directamente a la BD de Vicidial
 * - Este script usa SQL directo (más eficiente)
 */

require_once __DIR__ . '/../config/config.php';

$startTime = microtime(true);

// Modelos
$agentModel = new Agent();
$callModel = new Call();
$realtimeModel = new AgentRealtime();
$syncLog = new SyncLog();

try {
    // =====================================================
    // OPCIÓN A: CONEXIÓN DIRECTA A BD VICIDIAL (RECOMENDADO)
    // =====================================================
    
    // Configurar conexión a BD de Vicidial
    $vicidialDB = [
        'host' => '205.209.114.182',  // IP de Vicidial
        'user' => 'root',       // Usuario MySQL de Vicidial
        'pass' => '',      // Password MySQL de Vicidial
        'name' => 'asterisk'          // Nombre de BD (normalmente 'asterisk')
    ];
    
    // Conectar a Vicidial
    $viciConn = new PDO(
        "mysql:host={$vicidialDB['host']};dbname={$vicidialDB['name']};charset=utf8mb4",
        $vicidialDB['user'],
        $vicidialDB['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✓ Conectado a Vicidial DB\n";
    
    // =====================================================
    // 1. OBTENER AGENTES ACTIVOS
    // =====================================================
    $sqlAgents = "
        SELECT 
            vla.user,
            vu.full_name,
            vla.campaign_id,
            vla.status,
            vla.callerid,
            vla.last_call_time,
            vla.last_call_finish,
            vla.calls_today,
            vla.pause_code
        FROM vicidial_live_agents vla
        LEFT JOIN vicidial_users vu ON vla.user = vu.user
        WHERE vla.last_update_time > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
    ";
    
    $stmtAgents = $viciConn->query($sqlAgents);
    $agents = $stmtAgents->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✓ Obtenidos " . count($agents) . " agentes activos\n";
    
    $agentsUpdated = 0;
    
    foreach ($agents as $agent) {
        // Actualizar/Crear agente
        $agentModel->createOrUpdate([
            'vicidial_user' => $agent['user'],
            'name' => $agent['full_name'] ?? '',
            'campaign' => $agent['campaign_id'] ?? '',
            'phone' => $agent['callerid'] ?? '',
            'status' => $agent['status'] ?? 'UNKNOWN'
        ]);
        
        // Actualizar estado en tiempo real
        $realtimeModel->updateOrCreate($agent['user'], [
            'status' => $agent['status'] ?? 'UNKNOWN',
            'campaign' => $agent['campaign_id'] ?? '',
            'calls_today' => $agent['calls_today'] ?? 0
        ]);
        
        $agentsUpdated++;
    }
    
    echo "✓ Actualizados {$agentsUpdated} agentes\n";
    
    // =====================================================
    // 2. OBTENER LLAMADAS RECIENTES (últimos 5 minutos)
    // =====================================================
    $sqlCalls = "
        SELECT 
            uniqueid,
            channel,
            server_ip,
            campaign_id,
            call_date,
            start_epoch,
            end_epoch,
            length_in_sec,
            status,
            phone_code,
            phone_number,
            user,
            lead_id
        FROM vicidial_log
        WHERE call_date >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
        ORDER BY call_date DESC
    ";
    
    $stmtCalls = $viciConn->query($sqlCalls);
    $calls = $stmtCalls->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✓ Obtenidas " . count($calls) . " llamadas recientes\n";
    
    $callsProcessed = 0;
    
    foreach ($calls as $call) {
        $talkTime = $call['length_in_sec'] ?? 0;
        
        // Crear llamada si no existe
        $callModel->createCall([
            'uniqueid' => $call['uniqueid'],
            'agent_user' => $call['user'],
            'lead_id' => $call['lead_id'] ?? null,
            'phone_number' => $call['phone_number'] ?? '',
            'status' => $call['status'] ?? '',
            'campaign' => $call['campaign_id'] ?? '',
            'start_time' => $call['call_date'],
            'duration' => $talkTime,
            'talk_time' => $talkTime,
            'call_type' => 'OUTBOUND'
        ]);
        
        $callsProcessed++;
    }
    
    echo "✓ Procesadas {$callsProcessed} llamadas\n";
    
    // =====================================================
    // 3. ACTUALIZAR MÉTRICAS
    // =====================================================
    
    // Actualizar el tiempo de última llamada finalizada
    foreach ($agents as $agent) {
        if (!empty($agent['last_call_finish'])) {
            $realtimeModel->updateLastCallFinish($agent['user']);
        }
    }
    
    echo "✓ Métricas actualizadas\n";
    
    // =====================================================
    // REGISTRAR LOG EXITOSO
    // =====================================================
    $executionTime = round(microtime(true) - $startTime, 3);
    
    $syncLog->log(
        'vicidial_sync',
        'SUCCESS',
        "Agentes: {$agentsUpdated}, Llamadas: {$callsProcessed}",
        $executionTime
    );
    
    echo "✓ Sincronización completada en {$executionTime}s\n";
    
} catch (PDOException $e) {
    // Error de base de datos
    $executionTime = round(microtime(true) - $startTime, 3);
    
    $syncLog->log(
        'vicidial_sync',
        'ERROR',
        'Error DB: ' . $e->getMessage(),
        $executionTime
    );
    
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    
} catch (Exception $e) {
    // Otro error
    $executionTime = round(microtime(true) - $startTime, 3);
    
    $syncLog->log(
        'vicidial_sync',
        'ERROR',
        'Error: ' . $e->getMessage(),
        $executionTime
    );
    
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}

// =====================================================
// NOTA IMPORTANTE SOBRE TIEMPO ENTRE LLAMADAS
// =====================================================
/*
El "tiempo entre llamadas" se calcula automáticamente con:
- last_call_finish (cuándo terminó la última llamada)
- NOW() (tiempo actual)
- Diferencia = Tiempo desde última llamada

Esto se muestra en el dashboard usando:
SELECT TIMESTAMPDIFF(SECOND, last_call_finish, NOW()) as idle_time

Para un cálculo más preciso del tiempo ENTRE dos llamadas:
- Usamos la tabla 'calls' 
- Comparamos end_time de una llamada con start_time de la siguiente
- Esto lo hace el modelo Call->getTimeBetweenCalls()
*/
