<?php
/**
 * ==========================================
 * SINCRONIZACIÓN DE ZOOM
 * ==========================================
 * 
 * Script que sincroniza:
 * - Usuarios de Zoom
 * - Llamadas telefónicas (Phone Call Logs)
 * - Métricas de reuniones
 * 
 * Ejecutar cada 5 minutos via CRON
 */

require_once __DIR__ . '/../config/config.php';

$startTime = microtime(true);

try {
    echo "\n==========================================\n";
    echo "🔄 SINCRONIZACIÓN DE ZOOM\n";
    echo "==========================================\n";
    echo "Hora: " . date('Y-m-d H:i:s') . "\n\n";

    // Instanciar modelos
    $zoomAPI = new ZoomAPI();
    $zoomUser = new ZoomUser();
    $zoomCall = new ZoomCall();
    $syncLog = new SyncLog();

    // ==========================================
    // 1. SINCRONIZAR USUARIOS
    // ==========================================
    echo "📋 1. Sincronizando usuarios de Zoom...\n";
    
    $usersResponse = $zoomAPI->getUsers();
    
    if (isset($usersResponse['users'])) {
        $userCount = 0;
        foreach ($usersResponse['users'] as $user) {
            $userData = [
                'zoom_user_id' => $user['id'],
                'email' => $user['email'] ?? '',
                'first_name' => $user['first_name'] ?? '',
                'last_name' => $user['last_name'] ?? '',
                'status' => $user['status'] ?? 'active',
                'type' => $user['type'] ?? 1
            ];
            
            $zoomUser->createOrUpdate($userData);
            $userCount++;
            
            echo "   ✓ Usuario: {$userData['first_name']} {$userData['last_name']} ({$userData['email']})\n";
        }
        
        echo "   → Total usuarios sincronizados: $userCount\n\n";
        
        // Log de sincronización exitosa
        $syncLog->create([
            'source' => 'zoom_users',
            'status' => 'success',
            'message' => "Sincronizados $userCount usuarios",
            'execution_time' => round(microtime(true) - $startTime, 3)
        ]);
    } else {
        echo "   ⚠️ Error al obtener usuarios\n\n";
        $syncLog->create([
            'source' => 'zoom_users',
            'status' => 'error',
            'message' => 'Error al obtener usuarios: ' . json_encode($usersResponse),
            'execution_time' => round(microtime(true) - $startTime, 3)
        ]);
    }

    // ==========================================
    // 2. SINCRONIZAR LLAMADAS TELEFÓNICAS
    // ==========================================
    echo "📞 2. Sincronizando llamadas telefónicas...\n";
    
    // Obtener llamadas de las últimas 24 horas
    $from = date('Y-m-d', strtotime('-1 day'));
    $to = date('Y-m-d');
    
    $callsResponse = $zoomAPI->getPhoneCallLogs($from, $to);
    
    if (isset($callsResponse['call_logs']) && is_array($callsResponse['call_logs'])) {
        $callCount = 0;
        
        foreach ($callsResponse['call_logs'] as $call) {
            // Mapear datos de llamada - ESTRUCTURA CORRECTA
            $agentName = $call['caller_name'] ?? $call['owner']['name'] ?? 'Unknown';
            
            $callData = [
                'agent_user' => $agentName,
                'meeting_id' => $call['id'] ?? '',
                'meeting_uuid' => $call['id'] ?? uniqid('zoom_call_'),
                'topic' => ($call['direction'] ?? 'unknown') . ' - ' . ($call['callee_number'] ?? 'N/A'),
                'start_time' => isset($call['date_time']) ? date('Y-m-d H:i:s', strtotime($call['date_time'])) : date('Y-m-d H:i:s'),
                'end_time' => isset($call['call_end_time']) 
                    ? date('Y-m-d H:i:s', strtotime($call['call_end_time'])) 
                    : (isset($call['date_time']) && isset($call['duration']) 
                        ? date('Y-m-d H:i:s', strtotime($call['date_time']) + $call['duration']) 
                        : date('Y-m-d H:i:s')),
                'duration' => $call['duration'] ?? 0,
                'participants' => 2
            ];
            
            $zoomCall->createOrUpdate($callData);
            $callCount++;
            
            echo "   ✓ Llamada: {$agentName} - {$callData['duration']}s\n";
        }
        
        echo "   → Total llamadas sincronizadas: $callCount\n\n";
        
        $syncLog->create([
            'source' => 'zoom_calls',
            'status' => 'success',
            'message' => "Sincronizadas $callCount llamadas",
            'execution_time' => round(microtime(true) - $startTime, 3)
        ]);
    } else {
        echo "   ℹ️ No hay llamadas para sincronizar o error en la API\n\n";
    }

    // ==========================================
    // 3. SINCRONIZAR MÉTRICAS DE REUNIONES
    // ==========================================
    echo "📊 3. Sincronizando métricas de reuniones...\n";
    
    $metricsResponse = $zoomAPI->getMeetingMetrics();
    
    if (isset($metricsResponse['meetings']) && is_array($metricsResponse['meetings'])) {
        $meetingCount = 0;
        
        foreach ($metricsResponse['meetings'] as $meeting) {
            $meetingData = [
                'agent_user' => $meeting['host'] ?? 'Unknown',
                'meeting_id' => $meeting['id'] ?? '',
                'meeting_uuid' => $meeting['uuid'] ?? uniqid('zoom_meeting_'),
                'topic' => $meeting['topic'] ?? 'Meeting',
                'start_time' => isset($meeting['start_time']) ? date('Y-m-d H:i:s', strtotime($meeting['start_time'])) : date('Y-m-d H:i:s'),
                'end_time' => isset($meeting['end_time']) ? date('Y-m-d H:i:s', strtotime($meeting['end_time'])) : date('Y-m-d H:i:s'),
                'duration' => $meeting['duration'] ?? 0,
                'participants' => $meeting['participants_count'] ?? 0
            ];
            
            $zoomCall->createOrUpdate($meetingData);
            $meetingCount++;
            
            echo "   ✓ Reunión: {$meetingData['topic']} - {$meetingData['participants']} participantes\n";
        }
        
        echo "   → Total reuniones sincronizadas: $meetingCount\n\n";
        
        $syncLog->create([
            'source' => 'zoom_meetings',
            'status' => 'success',
            'message' => "Sincronizadas $meetingCount reuniones",
            'execution_time' => round(microtime(true) - $startTime, 3)
        ]);
    } else {
        echo "   ℹ️ No hay reuniones para sincronizar\n\n";
    }

    $totalTime = round(microtime(true) - $startTime, 3);
    echo "==========================================\n";
    echo "✅ Sincronización completada en {$totalTime}s\n";
    echo "==========================================\n\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    
    if (isset($syncLog)) {
        $syncLog->create([
            'source' => 'zoom_sync',
            'status' => 'error',
            'message' => $e->getMessage(),
            'execution_time' => round(microtime(true) - $startTime, 3)
        ]);
    }
    
    exit(1);
}
